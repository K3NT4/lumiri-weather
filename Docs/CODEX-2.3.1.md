# Uppdrag till Codex: Lumiri Weather 2.3.1

2.3.1 är årets sista uppdatering. Den ska rätta fel som användare kan märka och tacka dem som använder pluginet. Den ska inte innehålla stora nya funktioner.

**Utgångsläge:** 2.3.0 är publicerad på WordPress.org. Utgå från `main` (`2a8ee4a`).

**Läs också:**

- [KODGRANSKNING-2026-12-26.md](KODGRANSKNING-2026-12-26.md): hela listan med fel, bevis och kodplatser. Radnumren gäller `2a8ee4a`, så leta efter funktionsnamnet om något har flyttats.
- [DEVELOPMENT.md](DEVELOPMENT.md): bygge och översättningar.
- [RELEASING.md](RELEASING.md): publicering.

## Regler

1. Arbeta i en egen branch, t.ex. `release/2.3.1`, och öppna en PR mot `main`. Skapa ingen tagg och publicera inget. Det gör Kenta.
2. Koden måste fungera i PHP 7.4–8.6 och WordPress 6.8 och senare.
3. Ändra inga identifierare: sluggen `spelhubben-weather`, textdomänen, `sv_vader_options`, blocknamn, shortcodes, widget-id, hooks, CSS-klasser eller stilnyckeln `spelhubben`. `tests/rebrand_test.php` bevakar flera av dem.
4. Befintliga block, widgets och shortcodes ska behålla utseende och inställningar, utöver de rättade felen.
5. Skriv kod, kommentarer, commits och changelog på engelska. Nya texter i gränssnittet ska översättas till `sv_SE` och `nb_NO`.
6. Varje rättat fel ska ha ett nätverksfritt test som misslyckas före ändringen. Nya testfiler läggs till i `tests/run.php`.
7. Redigera källfilerna och kör sedan `npm run build:assets`. Ändra aldrig minifierade filer för hand.
8. Gör en commit per punkt. Städa inte orelaterad kod.

## Del A: måste med

### A1. Larmgränser i rätt enhet

**Filer:** `admin/page-alerts.php`, `sv_vader_get_alerts()` i `includes/format.php`

Fälten visar användarens enhet, men värdet sparas och tolkas som °C, m/s och mm.

- Fortsätt att lagra värdena metriskt.
- Räkna om till vald enhet vid visning, både i fälten och i listan "How it works". Räkna tillbaka när formuläret sparas.
- Behåll det sparade värdet om användaren inte ändrade fältet. Annars förskjuts gränsen lite av avrundningen vid varje sparning.
- Visa tum med två decimaler och `step="0.01"`.
- Jämför larm i metriska enheter, avrundat till en decimal som i dag. Då försvinner även felet att 6,0 mm inte larmar vid gränsen 5 mm när enheten är tum.
- Migrera inte sparade värden, eftersom det inte går att veta vilken enhet användaren menade. Be användarna kontrollera sina gränser i Upgrade Notice.

**Klart när:** 5 °F sparas som -15 °C och larmar vid -16 °C men inte vid 0 °C. Att spara ett oförändrat formulär ändrar inget värde. Metriska webbplatser fungerar som förut.

### A2. NOAA: rätt station eller ingen alls

**Fil:** `sv_vader_tide_noaa()` i `includes/providers.php`

API:et ignorerar `bbox`, så Stockholm får tidvatten från Eastport i Maine.

- Hämta `stations.json?type=tidepredictions`. Filtret är kontrollerat mot API:et och ger omkring 3 500 stationer (2 MB).
- Spara bara id, latitud och longitud i cachen, i 7 dagar.
- Beräkna avståndet med haversine och returnera `null` om närmaste station är längre bort än 50 km.

**Klart när:** Seattle får station 9447130. Stockholm får `null`, och ingen prognos begärs.

### A3. Tidvattentider

**Fil:** tidvattendelen i `includes/class-renderer.php`

- Använd `wp_date()` i stället för `date_i18n()`, så att tiden visas i webbplatsens tidszon.
- Ta bort passerade händelser före `array_slice(..., 0, 5)`.
- Skriv ut tidszonen, som i sol- och månpanelen.
- Visa inte rutan om inga kommande händelser finns.

**Klart när:** 12:00 UTC visas som 13:00 för Europe/Stockholm på vintern, och gårdagens händelser inte syns.

### A4. Kort cache vid fel

**Fil:** `includes/class-sv-vader.php`

- **Tidvatten:** cacha misslyckade hämtningar i 2 minuter. I dag görs nya anrop vid varje sidvisning.
- **Dygns- och timprognos:** cacha en tom lista i 2 minuter i stället för hela cachetiden.
- **Leverantörsjämförelse:** använd 2 minuter om någon källa har status `request_failed`.
- **Byte av tidvattenkälla:** ta med `tide_provider` och den egna adressen i den yttre cachenyckeln. Hasha värdena, så att en token i adressen inte syns.

**Klart när:** tre sidvisningar i rad vid ett API-fel bara ger anrop första gången, och ett nytt försök görs efter 2 minuter.

### A5. Blockskriptets version

**Fil:** `blocks/spelhubben-weather/index.asset.php`

Versionen är kvar på `2.2.5`. Sätt den till `2.3.1` och testa att den alltid är samma som `SV_VADER_VER`.

### A6. FMI: närmaste station och giltigt värde

**Fil:** `sv_vader_fmi_current()` i `includes/providers.php`

- Gruppera mätserierna per station och läs stationens position ur svaret. Välj den närmaste. Blanda inte värden från flera stationer.
- Ta senaste giltiga värde per parameter och hoppa över `NaN`. För `r_1h` är det sista värdet ofta `NaN`.
- Använd inte värden som är äldre än 2 timmar.
- Rätta kommentaren om `LIBXML_NOCDATA`. Flaggan skyddar inte mot entitetsattacker.

**Klart när:** ett sparat testsvar med Kaisaniemi och Kumpula ger Kaisaniemis värden för 60.175, 24.944, oavsett stationernas ordning.

### A7. Kartan ska överleva en flytt i DOM

**Fil:** `cleanupNode()` i `assets/map.js`

När ett kort flyttas, t.ex. av en slider, rivs kartan och startas aldrig igen.

- Hoppa över städningen om noden fortfarande är ansluten (`node.isConnected`).
- Ta annars bort `data-inited` när kartan rivs, så att den kan starta om.
- Städa även när den borttagna noden själv är kortet.

**Klart när:** `tests/map_runtime_test.js` täcker både flytt och borttagning, för källfilen och den minifierade filen.

### A8. Återställning till standard

**Filer:** `admin/page-settings.php`, `admin/admin.php`

- Flytta ut `svv_reset`-meddelandet ur villkoret för `svv_import_status`. I dag visas det aldrig.
- Fråga innan återställning, och nämn att API-nycklar raderas.
- Skapa ett nytt `cache_salt` vid återställning. I dag blir det `1`, vilket kan väcka gammal cache.

### A9. Tack till användarna

Se del C.

## Del B: ta med om del A är klar och testad

Gör punkterna i ordning. Hoppa hellre över en punkt än att skynda igenom den.

1. **Väderikon utan Open-Meteo.** Yr skickar `next_1_hours.summary.symbol_code`. Översätt den med `sv_vader_symbol_code_to_wmo()`, som redan finns. För övriga källor: välj ikon efter nederbörd och moln när ingen kod finns. Visa inte regnikon om temperaturen är under 0 °C.
2. **Rättvis median.** Använd medelvärdet av de två mittersta värdena vid jämnt antal källor. I dag ger 2 °C och 6 °C resultatet 2 °C. Beräkna vindriktning som cirkulärt medelvärde: 340, 350, 0, 10 och 20 grader ska ge 0.
3. **Tum med två decimaler.** 1 mm regn visas i dag som "0.0 in".
4. **Snö från OpenWeatherMap.** Lägg ihop `rain.1h` och `snow.1h`.
5. **Snabbare karta.** Lägg till `--minify` i `build:openlayers`. Filen går från 701 till omkring 221 kB. Kontrollera att licenstexterna finns kvar.
6. **Kartan ska inte fånga sidans scroll.** Stäng av hjulzoom i OpenLayers, som Leaflet redan gör.
7. **Reglage för larm.** Inställningen `show_alerts` finns, men saknar reglage i admin. Lägg till en kryssruta på larmsidan.
8. **Tillgänglighet.** Ge väderikonen vädertexten som `alt` när texten inte skrivs ut, och ge kartan ett namn med platsen.
9. **Avinstallation i multisite.** Städa alla webbplatser med `get_sites()`, `switch_to_blog()` och `restore_current_blog()`. I dag blir API-nycklar kvar.

## Del C: tack till användarna

Tonen ska vara varm och kort. Be inte om betyg eller pengar i samma meddelande. Nämn inga användarsiffror.

### C1. Meddelande i admin

- Visa det bara på pluginets egna adminsidor och bara för användare med `manage_options`. Visa det aldrig för besökare eller på WordPress-panelen.
- Användaren ska kunna stänga det för gott. Följ mönstret i `includes/reviews.php`: formulär, nonce, behörighetskontroll och ett sparat val.
- Spara valet i `sv_vader_thanks_2026_dismissed`. Prefixet `sv_vader_` gör att avinstallationen tar bort det.
- Sluta visa det automatiskt efter den 31 januari 2027.
- Visa inte recensionspåminnelsen samtidigt. Tacket går först.
- Gör inga externa anrop och ingen spårning.

| Språk | Rubrik | Text | Knapp |
|---|---|---|---|
| Engelska (källa) | Thank you for a great year! | Thank you for using Lumiri Weather. Every question, bug report, translation and idea has helped make it better. We wish you a happy new year with plenty of clear skies! | Thanks, close |
| `sv_SE` | Tack för ett fint år! | Tack för att du använder Lumiri Weather. Varje fråga, felrapport, översättning och idé har gjort det bättre. Vi önskar dig ett gott nytt år med massor av klar himmel! | Tack, stäng |
| `nb_NO` | Takk for et flott år! | Takk for at du bruker Lumiri Weather. Hvert spørsmål, hver feilrapport, oversettelse og idé har gjort det bedre. Vi ønsker deg et godt nytt år med masse klar himmel! | Takk, lukk |

**Klart när:** tester täcker behörighet, nonce, rätt sidor, stängning, slutdatum och att recensionspåminnelsen väntar.

### C2. `readme.txt`

Ta bara med det som faktiskt blev klart. Lägg till punkter från del B om de kom med.

```text
= 2.3.1 =

- Thank you to everyone who used, tested, translated and gave feedback on Lumiri Weather this year. Happy new year!
- Fixes alert thresholds on sites that use °F, km/h, mph, knots or inches. Please check your saved limits.
- Tides (experimental) use a nearby NOAA station or none at all, show the site's local time and skip past events.
- FMI uses the nearest weather station and the latest valid readings.
- Short outages no longer hide forecasts for the full cache time or slow down pages with tides.
- Maps keep working when a slider or page builder moves the weather card.
- Settings ask for confirmation before a reset.
```

Upgrade Notice (högst 300 tecken):

```text
= 2.3.1 =
Fixes alert limits for °F, km/h, mph, knots and inches. Check your limits under Lumiri Weather → Alerts after updating. Also improves tides, FMI data and maps. Thank you for using Lumiri Weather this year!
```

Behåll posten för 2.3.0. Lägg en utförligare lista i `Docs/CHANGELOG.md`, i samma format som tidigare versioner.

### C3. Text till GitHub-releasen

Lägg texten i PR-beskrivningen så att Kenta kan använda den vid publicering:

```markdown
## Thank you for a great year

This is the last Lumiri Weather update of 2026. In December, Spelhubben Weather became Lumiri Weather, and your settings, blocks and shortcodes came along.

Thank you to everyone who installed the plugin, reported a problem, suggested an idea, helped with a translation or left a review. You made it better.

This release focuses on reliability: correct alert limits in every unit, better tide and FMI data, and maps that keep working when the page changes.

**After updating:** if you use °F, km/h, mph, knots or inches, check your limits under Lumiri Weather → Alerts.

Happy new year, and clear skies!
```

## Del D: vänta till 2.4.0

- **Blockets standardvärden** ska ärvas från webbplatsen (#41). Det kan ändra befintliga block och kräver ett beslut av Kenta.
- **Senast fungerande väderdata** ska visas när alla källor är nere, med tydlig tidsangivelse (#36). Det är den mest värdefulla förbättringen för besökare.
- **Konfigurationsbyggare, sparade konfigurationer och flera platser** (#34, #35, #37).
- **Platsens egen tidszon** för timprognosen (#38).
- **Ladda Leaflet först när OpenLayers misslyckas.** Det sparar 148 kB per sida med karta.
- **Schemalagt CI-jobb** som anropar varje källa och kontrollerar svarets format. Det hade kunnat fånga NOAA- och FMI-felen.
- **Städning i en egen PR:** `.gitignore`, `node_modules`, `.vs` och oanvända konstanter.
- Övriga punkter i kodgranskningen.

## Version och kontroll

Sätt `2.3.1` i:

- `spelhubben-weather.php`: både `Version` och `SV_VADER_VER`
- `readme.txt`: `Stable tag`
- `package.json` och `package-lock.json`
- `blocks/spelhubben-weather/index.asset.php`
- versionsmärket i `README.md`

Uppdatera `.pot`, `.po`, `.mo`, `.l10n.php` och JSON-filerna enligt [DEVELOPMENT.md](DEVELOPMENT.md). Uppdatera också `Docs/ROADMAP.md`, där 2.3.0 fortfarande står som opublicerad.

Kör:

```bash
npm ci
npm run build:assets
npm run check:release
find . -path ./node_modules -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l
```

`npm ci` kan ändra incheckade filer i `node_modules`. Ta inte med dem i någon commit.

Testa sedan i en riktig WordPress, om en sådan finns:

- uppdatering från 2.3.0 med sparade inställningar
- larmsidan med metriska och imperiala enheter
- block, widget och shortcode, med och utan karta
- tackmeddelandet på svenska, norska och engelska
- Plugin Check

## Lämna över så här

Beskriv i PR:en vilka punkter som är klara, vilka som hoppades över och varför, testresultaten, och vad som inte kunde testas. Kenta granskar, godkänner och publicerar.
