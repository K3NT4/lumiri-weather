# Kodgranskning av Lumiri Weather 2.3.0

Datum: 2026-12-26. Granskad commit: `2a8ee4a`.

**Omfattning:** all egen PHP, JavaScript och CSS, blocket, byggskripten och GitHub-workflows. Tredjepartskod (`node_modules`, Leaflet, OpenLayers) och översättningarnas innehåll är inte granskade.

**Testläge:** `php tests/run.php`, `node tests/map_runtime_test.js` och PHP-lint (8.5) går igenom. Inget av felen nedan fångas av testerna. Pluginet har inte körts i en riktig WordPress-installation.

**Hur säkert är det?**

- **Bekräftat**: återskapat genom att köra koden (med WordPress-funktioner ersatta av stubbar) eller genom anrop till det riktiga API:et.
- **Läst**: följer av koden, men är inte kört.
- **Känt**: står redan i [ROADMAP.md](ROADMAP.md), oftast under #41.

## Åtgärda först

| # | Problem | Status |
|---|---|---|
| 1 | Larmgränser sparas i fel enhet för °F, km/h, mph, knop och tum | Bekräftat |
| 2 | NOAA-tidvatten hämtas från fel världsdel | Bekräftat |
| 3 | Tidvattentider visas i UTC utan att det framgår, och passerade tider tar plats | Läst |
| 4 | Blocket ignorerar webbplatsens standardinställningar | Läst, känt |
| 5 | FMI: fel station, och nederbörd saknas oftast | Bekräftat, stationsvalet känt |
| 6 | Misslyckade anrop cachas fel, åt båda hållen | Bekräftat |
| 7 | Webbläsare kan köra ett gammalt blockskript efter uppdatering | Läst |

### 1. Larmgränser sparas i fel enhet

**Var:** `admin/page-alerts.php:12-18` och `:104-138`, `includes/format.php:245-255`

Larmsidan visar fälten med användarens enhet (t.ex. °F), men värdet sparas och tolkas alltid som °C, m/s och mm. Den som skriver 5 i fältet "Extreme Cold (°F)" får i praktiken gränsen 5 °C, alltså 41 °F. I testet larmade pluginet för extrem kyla vid 32 °F. Även standardvärdena visas fel: "-15 °F" betyder egentligen -15 °C.

**Åtgärd:** räkna om till metriskt när formuläret sparas och tillbaka när det visas. Redan sparade värden går inte att tolka säkert, så ta upp ändringen i ändringsloggen.

### 2. NOAA-tidvatten hämtas från fel världsdel

**Var:** `includes/providers.php:847-871`

Koden skickar `bbox` till NOAA:s stationslista, men API:et ignorerar parametern och svarar med alla 302 stationer. Koden tar sedan den närmaste utan någon avståndsgräns. För Stockholm blir det Eastport i Maine, vars tidvatten visas som lokalt.

**Åtgärd:** beräkna avståndet själv (haversine), sätt en maxgräns på t.ex. 50 km och returnera annars "ingen täckning". Begär bara stationer med tidvattenprognos (`type=tidepredictions`) och cacha stationslistan länge.

### 3. Tidvattentider i UTC, och passerade tider visas

**Var:** `includes/class-renderer.php:401-405`, `includes/providers.php:873`

`date_i18n()` får en vanlig Unix-tidsstämpel och skriver då ut UTC. I Sverige blir tiderna en eller två timmar fel. NOAA-svaret börjar dessutom vid midnatt UTC, och listan visar de fem första händelserna utan att ta bort dem som redan har varit.

**Åtgärd:** använd `wp_date()`, filtrera bort passerade händelser före `array_slice()` och skriv ut tidszonen.

### 4. Blocket ignorerar webbplatsens standardinställningar

**Var:** `blocks/spelhubben-weather/block.json:12-35`, `includes/class-block.php:23-50`

`block.json` har fasta standardvärden för bland annat ort, layout, karta, enheter, datumformat och larm. WordPress fyller alltid i dem, så reservvärdena (`?? $opts[...]`) i `class-block.php` används aldrig. Ett nytt block visar Stockholm i metriska enheter även om webbplatsen är inställd på en annan ort och imperial. Mönster utan angiven ort, t.ex. "Weather card", får samma problem.

**Åtgärd:** ta bort standardvärdena för de attribut som ska ärvas och visa "Använd webbplatsens standard" i redigeraren. Befintliga block kan ändra utseende, eftersom WordPress inte sparar värden som är lika med standardvärdet. Det kräver ett beslut eller en migrering.

### 5. FMI: fel station, och nederbörd saknas oftast

**Var:** `includes/providers.php:424-442`

- **Fel station:** svaret innehåller flera stationer, och varje ny station skriver över den förra. Den sista vinner, inte den närmaste. För koordinater vid Kaisaniemi i Helsingfors returnerades Kumpulas värden: 5,0 °C och 6,1 m/s i stället för 5,3 °C och 5,2 m/s.
- **Nederbörd saknas:** koden tar det allra sista värdet i serien. För `r_1h` var det `NaN` vid båda stationerna, vilket blir `null`.
- **Missvisande kommentar:** `LIBXML_NOCDATA` skyddar inte mot entitetsattacker, vilket kommentaren på rad 414 påstår.

**Åtgärd:** gruppera per station, välj den närmaste och ta senaste giltiga värde per parameter med en åldersgräns.

### 6. Misslyckade anrop cachas fel

**Var:** `includes/class-sv-vader.php:125`, `:154-155`, `:184-185`, `:216-217`

- **Tidvatten cachas inte alls vid fel.** Tre sidvisningar gav tre nya anrop i testet. Med 8 sekunders timeout kan ett trasigt tidvatten-API göra varje sidvisning långsam.
- **Dygns- och timprognoser cachas för länge vid fel.** En tom lista sparas under hela cachetiden, så ett kort avbrott hos Open-Meteo döljer prognosen länge om cachetiden är lång. Detsamma gäller leverantörsjämförelsen.

**Åtgärd:** använd samma korta felcache (2 minuter) som `get_current_weather()` redan har. Hänger ihop med #36.

### 7. Gammalt blockskript efter uppdatering

**Var:** `blocks/spelhubben-weather/index.asset.php:11`

Versionen är fortfarande `2.2.5`, men `index.js` har ändrats sedan dess. Adressen till skriptet är därför oförändrad, och webbläsare eller CDN kan servera den gamla filen.

**Åtgärd:** höj versionen och låt `scripts/release-check.sh` kontrollera att den stämmer med pluginversionen.

## Bör åtgärdas

### Fel i väderdata

- **Avrundning i tum** (`includes/format.php:243`, `:255`, `:100-104`). Bekräftat. Larmjämförelsen görs på värden avrundade till en decimal. Med gränsen 5 mm och tum som enhet larmar inte 6,0 mm, men 6,4 mm gör det. 1 mm regn visas som "0.0 in". Jämför i metriska enheter och visa tum med två decimaler.
- **Medianen drar nedåt** (`includes/providers.php:572-574`). Bekräftat. Vid jämnt antal källor väljs det lägre mittvärdet: 2 °C och 6 °C ger 2 °C. Använd medelvärdet av de två mittersta.
- **Vindriktning runt norr** (samma ställe). Bekräftat, känt. Riktningarna 340, 350, 0, 10 och 20 grader ger 20 i stället för 0. Beräkna ett cirkulärt medelvärde.
- **Ikon saknas utan Open-Meteo** (`includes/providers.php:280`, `:478`, `:512`). Läst. SMHI, Yr, FMI, OpenWeatherMap och WeatherAPI returnerar alltid `code => null`, så ingen väderikon visas om bara de används. Yr skickar `symbol_code`, och `sv_vader_symbol_code_to_wmo()` finns redan. Översätt även de andra tjänsternas koder, eller välj ikon efter moln och nederbörd.
- **Snö saknas från OpenWeatherMap** (`includes/providers.php:470-476`). Läst. Bara `rain.1h` läses, inte `snow.1h`.
- **MET Norways villkor** (`includes/providers.php:252`, `:293`). Läst. Villkoren begär högst fyra decimaler i koordinater, men geokodaren ger fem. API:et svarar 200 i dag, så inget är trasigt. Avrunda för att följa villkoren och få bättre cacheträffar.

### Karta

- **Kartan försvinner om elementet flyttas i DOM** (`assets/map.js:256-272`). Bekräftat. När ett kort flyttas, t.ex. av en slider, rivs kartan men `data-inited` ligger kvar, så den startas aldrig igen. Ta bort `data-inited` vid städning och hoppa över noder som fortfarande är anslutna (`node.isConnected`). Städningen missar också fallet där själva kortet är den borttagna noden.
- **OpenLayers fångar sidans scroll** (`assets/openlayers-entry.js:15-29`). Läst. Leaflet startas med `scrollWheelZoom: false`, men OpenLayers använder sina standardinteraktioner med hjulzoom. Stäng av hjulzoom så att motorerna beter sig lika.
- **OpenLayers levereras ominifierat** (`package.json`, `build:openlayers`). Bekräftat. Filen är 701 kB (130 kB gzip). Minifierad blir den 221 kB (63 kB gzip). Lägg till `--minify`.
- **Läget "auto" laddar båda kartbiblioteken** (`includes/class-assets.php:176-186`). Läst. Leaflet (148 kB) laddas alltid i förväg som reserv. Hämta det bara när OpenLayers misslyckas.
- **Kortets skalning beror på om kartan visas** (`assets/map.js:221-254`). Läst. `--svv-scale` sätts bara i kartskriptet, så samma kort får olika textstorlek med och utan karta. Flytta skalningen till ett eget skript eller till CSS.
- **Dolda kartor försöker starta var 300:e ms utan slut** (`assets/map.js:145-149`). Känt.

### Admin

- **Bekräftelsen efter återställning visas aldrig** (`admin/page-settings.php:16-36`). Läst. Kontrollen av `svv_reset` ligger inuti villkoret för `svv_import_status`. Flytta ut den.
- **"Reset to defaults" raderar API-nycklar utan att fråga** (`admin/page-settings.php:87-91`, `admin/admin.php:410`). Läst. Lägg till en bekräftelse.
- **Återställning kan väcka gammal cache** (`includes/options.php:40`, `:134`). Bekräftat att saltet återgår till `1`. Behåll det nuvarande saltet eller skapa ett nytt.
- **Shortcode-byggaren jämför med fasta värden** (`admin/admin.js:342-351`). Läst. Attribut utelämnas när de är lika med pluginets gamla standard, inte webbplatsens. Väljer man exakt Open-Meteo, SMHI och Yr utelämnas `providers`, och då används alla aktiverade källor. Skriv alltid ut valen, eller jämför med de sparade inställningarna.
- **WPBakery kan inte stänga av kartan** (`includes/integrations/vc.php:71-76`). Läst, inte testat i WPBakery. En urkryssad ruta utelämnar normalt attributet, och då gäller den globala standarden, som är på. Använd en lista med Ja och Nej.
- **Attributionskontrollen kan ta omkring 2,5 minuter** (`admin/admin.php:263-294`). Känt.

### Avinstallation, cache och statistik

- **Avinstallation i multisite städar bara en webbplats** (`uninstall.php:29-98`). Läst. Inställningar, inklusive API-nycklar, blir kvar på övriga webbplatser. Loopa med `get_sites()` och `switch_to_blog()`.
- **Byte av tidvattenkälla slår inte igenom direkt** (`includes/class-sv-vader.php:199`). Läst. Den yttre cachenyckeln innehåller inte källan, så den gamla källans data visas tills cachen löper ut. Datan cachas dessutom i två lager, där det ena räcker.
- **Statistiken skriver till databasen vid varje sidvisning** (`includes/class-sv-vader.php:452-476`). Läst. Skrivningen är samlad men sker även när allt kommer från cachen, och samtidiga besök kan skriva över varandras siffror. Stickprov eller en avstängningsknapp räcker.

### Repo och bygge

- **`node_modules` och `.vs` är incheckade, och `.gitignore` saknas.** Känt. Det rör sig om 2 331 filer och 44 MB, inklusive en `esbuild.exe` för Windows. Kör `git rm -r --cached` på båda och lägg till en `.gitignore`.
- **`tests/tide_test.php` körs aldrig i CI.** Bekräftat. Den saknas i `tests/run.php` och kräver en riktig WordPress-installation. Skriv ett nätverksfritt test som täcker punkt 2, 3 och 6.
- **Terser har en känd sårbarhet** (GHSA-6jpm-p5cq-9q44, måttlig). Bekräftat med `npm audit`. Det är ett byggverktyg och påverkar inte besökare. `npm audit fix` ska räcka.
- **GitHub Actions är låsta till taggar, inte commits.** Läst. Det gäller `checkout`, `setup-node` och `setup-php`. Deploy-steget är redan låst till en commit.

## Mindre saker

- Widgeten tillåter 1–14 dagar, men API-lagret begränsar till 3–10 (`includes/Widget/class-widget.php:78`, `:324-328`). Känt.
- Widgetens standardort är alltid Stockholm, inte webbplatsens ort (`includes/Widget/class-widget.php:29`, `:140`).
- `wp_kses_post()` tar bort `tabindex` i WordPress före 7.1. Timprognosen i widgeten går då inte att fokusera med tangentbord, trots att 6.8 stöds (`includes/Widget/class-widget.php:127`).
- 31 av konstanterna i `includes/constants.php` används ingenstans, och vissa motsäger koden: maxhöjden för kartan anges till 600 px men tillämpas inte. Ta bort dem eller börja använda dem.
- `sv_vader_wmo_text()` finns i två versioner med olika texter. Den i `includes/providers.php:521` används aldrig, eftersom `includes/i18n.php` laddas först.
- `admin/admin.js:104-109` sätter in en URL med `innerHTML`. Servern sanerar den, men `textContent` är säkrare.
- Hårdkodad svensk text "Ingen fil vald" i `admin/admin.js:165`, felsökningskommentaren `<!-- SVV-MOON -->` i renderingen, ett ensamt "°" när max- eller mintemperatur saknas, samt ikoner och karta utan textalternativ. Allt är känt.

## Det som ser bra ut

- AJAX- och formulärhanterarna kontrollerar både behörighet och nonce.
- Utdata escapas genomgående. Jag hittade ingen XSS eller SQL-injektion.
- Den egna tidvattenadressen kräver HTTPS och anropas med `wp_safe_remote_get`.
- Exporten utelämnar API-nycklar som standard, och importen validerar filen ordentligt.
- Publicering till WordPress.org kräver rätt tagg, godkänd CI och manuellt godkännande.

## Föreslagen ordning

1. **2.3.1, små och avgränsade fixar:** punkt 1, 2, 3, 6 och 7, återställningsmeddelandet och kartan som försvinner vid flytt.
2. **2.4.0, tillsammans med #41 och #36:** punkt 4 och 5, median och vindriktning, ikoner per källa, avrundning i tum och multisite-avinstallation.
3. **Separat städ-PR:** `.gitignore`, `node_modules`, `.vs`, oanvända konstanter och minifierad OpenLayers.
