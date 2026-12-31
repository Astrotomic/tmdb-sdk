<?php

namespace Tests\Feature\Values;

use Astrotomic\Tmdb\Data\ChangeItem;
use Astrotomic\Tmdb\Data\Country as CountryData;
use Astrotomic\Tmdb\Data\Language as LanguageData;
use Astrotomic\Tmdb\Data\Translation;
use Astrotomic\Tmdb\Data\WatchProvider;
use Astrotomic\Tmdb\Requests\Collections\GetImagesRequest as CollectionImagesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetAlternativeTitlesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetImagesRequest as MovieImagesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetImagesRequest as TvImagesRequest;
use Astrotomic\Tmdb\Requests\WatchProviders\GetMovieProvidersRequest;
use Astrotomic\Tmdb\Requests\WatchProviders\GetTvProvidersRequest;
use Astrotomic\Tmdb\TMDB;
use Astrotomic\Tmdb\Values\Country;
use Astrotomic\Tmdb\Values\Language;
use Astrotomic\Tmdb\Values\Locale;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class IsoValuesTest extends TestCase
{
    public function test_country_lookup_and_serialization(): void
    {
        $country = Country::from('de');

        self::assertSame('DE', $country->alpha2);
        self::assertSame('DEU', $country->alpha3);
        self::assertSame('276', $country->numeric);
        self::assertSame('Germany', $country->name);
        self::assertContains('EUR', $country->currencies);
        self::assertTrue($country->equals(Country::from('DEU')));
        self::assertTrue($country->equals(Country::from('Germany')));
        self::assertTrue($country->equals(Country::from('276')));
        self::assertSame('DE', (string) $country);
        self::assertSame('"DE"', json_encode($country));
        self::assertNull(Country::tryFrom(null));
        self::assertNull(Country::tryFrom(''));
        self::assertNull(Country::tryFrom('not a country'));
    }

    public function test_language_lookup_and_serialization(): void
    {
        $language = Language::from('DE');

        self::assertSame('de', $language->alpha2);
        self::assertSame('German', $language->name);
        self::assertSame('deu', $language->alpha3T);
        self::assertSame('ger', $language->alpha3B);
        self::assertTrue($language->equals(Language::from('deu')));
        self::assertTrue($language->equals(Language::from('ger')));
        self::assertTrue($language->equals(Language::from('German')));
        self::assertTrue($language->equals(Language::from('Deutsch')));
        self::assertSame('de', (string) $language);
        self::assertSame('"de"', json_encode($language));
        self::assertNull(Language::tryFrom(''));
        self::assertNull(Language::tryFrom(null));
    }

    public function test_locale_normalization(): void
    {
        $locale = Locale::from('EN_us');

        self::assertSame('en-US', $locale->code());
        self::assertTrue($locale->equals(new Locale(Language::from('en'), Country::from('US'))));
        self::assertSame('"en-US"', json_encode($locale));
        self::assertSame('en', Locale::from('en')->code());
        self::assertNull(Locale::from('en')->country);
        self::assertNull(Locale::tryFrom('invalid'));
        self::assertNull(Locale::tryFrom(null));
    }

    public function test_nonstandard_api_codes_are_preserved(): void
    {
        $country = Country::fromApi('xx');
        $language = Language::fromApi('XX');

        self::assertSame('XX', $country->alpha2);
        self::assertNull($country->name);
        self::assertNull($country->alpha3);
        self::assertSame('xx', $language->alpha2);
        self::assertNull($language->name);
        self::assertNull($language->alpha3T);
        self::assertSame('xx-XX', (string) new Locale($language, $country));
    }

    public function test_malformed_api_code_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Country::fromApi('not a code');
    }

    public function test_connector_and_country_filter_serialization(): void
    {
        $country = Country::from('DE');
        $tmdb = new TMDB('token', language: Locale::from('de-DE'), region: $country);

        self::assertSame(['language' => 'de-DE', 'region' => 'DE'], $tmdb->defaultQuery());
        self::assertSame([], (new TMDB('token'))->defaultQuery());
        self::assertSame(['watch_region' => 'DE'], (new GetMovieProvidersRequest($country))->defaultQuery());
        self::assertSame(['watch_region' => 'DE'], (new GetTvProvidersRequest($country))->defaultQuery());
        self::assertSame(['country' => 'DE'], (new GetAlternativeTitlesRequest(42, $country))->defaultQuery());
    }

    public function test_image_language_filters(): void
    {
        foreach ([CollectionImagesRequest::class, MovieImagesRequest::class, TvImagesRequest::class] as $request) {
            self::assertSame([], (new $request(42))->defaultQuery());
            self::assertSame(['include_image_language' => 'null'], (new $request(42, null))->defaultQuery());
            self::assertSame(
                ['include_image_language' => 'en,de-DE,null'],
                (new $request(42, Language::from('en'), Locale::from('de-DE'), null, Language::from('en')))->defaultQuery()
            );
        }
    }

    public function test_dto_hydration_preserves_api_labels_and_missing_codes(): void
    {
        $country = CountryData::fromArray(['iso_3166_1' => 'DE', 'name' => 'Deutschland']);
        $language = LanguageData::fromArray(['iso_639_1' => 'de', 'name' => 'Deutsch', 'english_name' => 'German']);

        self::assertInstanceOf(Country::class, $country->iso3166);
        self::assertSame('Deutschland', $country->name);
        self::assertSame('Germany', $country->iso3166->name);
        self::assertInstanceOf(Language::class, $language->iso639);
        self::assertSame('Deutsch', $language->name);
        self::assertSame('German', $language->iso639->name);

        $change = ChangeItem::fromArray([
            'id' => 'change',
            'action' => 'updated',
            'time' => '2025-01-01T00:00:00Z',
            'iso_639_1' => '',
            'iso_3166_1' => null,
        ]);

        self::assertNull($change->iso639);
        self::assertNull($change->iso3166);

        $translation = Translation::fromArray([
            'iso_639_1' => 'xx',
            'iso_3166_1' => 'XX',
            'name' => '',
            'english_name' => 'Unknown',
            'data' => [],
        ]);

        self::assertSame('xx', $translation->iso639->alpha2);
        self::assertSame('XX', $translation->iso3166?->alpha2);
    }

    public function test_provider_priorities_use_canonical_country_keys(): void
    {
        $provider = WatchProvider::fromArray([
            'provider_id' => 42,
            'provider_name' => 'Example',
            'display_priority' => 1,
            'logo_path' => '/logo.png',
            'display_priorities' => ['de' => 3],
        ]);

        self::assertSame(['DE' => 3], $provider->displayPriorities);
        self::assertSame(3, $provider->priorityFor(Country::from('DEU')));
        self::assertNull($provider->priorityFor(Country::from('US')));
    }
}
