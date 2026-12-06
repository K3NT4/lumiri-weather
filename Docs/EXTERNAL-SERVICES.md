# External services and privacy

Lumiri Weather fetches weather, location and optional tide data from your WordPress server. It caches the results locally. The plugin sets no cookies and adds no analytics. Service operators may receive normal network information such as the requesting server’s IP address. Interactive maps make separate requests from visitors’ browsers.

| Service | When it is used and what is sent | Provider policies |
| --- | --- | --- |
| Open-Meteo | Place names and the request language for location lookup. Coordinates and forecast parameters for hourly and daily forecasts. Also supplies current conditions when selected. The public API used by this plugin is for non-commercial use. | [Terms and privacy](https://open-meteo.com/en/terms) |
| SMHI | Coordinates for current conditions when selected. | [Open-data terms](https://www.smhi.se/data/om-smhis-data/villkor-for-anvandning), [privacy](https://www.smhi.se/om-smhi/hantering-av-personuppgifter) |
| Finnish Meteorological Institute (FMI) | A location search area for weather observations when selected. | [Open-data licence](https://en.ilmatieteenlaitos.fi/open-data-licence), [site information and privacy](https://en.ilmatieteenlaitos.fi/site-information) |
| MET Norway (Yr and Nowcast) | Coordinates for current or short-range conditions when selected. Requests include the optional administrator-configured contact email or URL. | [API terms](https://docs.api.met.no/doc/TermsOfService.html), [privacy](https://www.met.no/en/About-us/Privacy) |
| OpenWeatherMap | Coordinates, language and the configured API key for current conditions when enabled. | [API terms and licensing](https://openweathermap.org/guide), [privacy](https://openweather.co.uk/privacy-policy) |
| WeatherAPI.com | Coordinates, language and the configured API key for current conditions when enabled. | [Terms](https://www.weatherapi.com/terms), [privacy](https://www.weatherapi.com/privacy) |
| OpenStreetMap | When an interactive map loads, the visitor’s browser sends tile coordinates directly to the tile service. The service can receive the visitor’s IP address and referrer. | [Tile usage policy](https://operations.osmfoundation.org/policies/tiles/), [terms](https://osmfoundation.org/wiki/Terms_of_Use), [privacy](https://osmfoundation.org/wiki/Privacy_Policy) |
| WorldTides | Coordinates and the configured API key for optional tide predictions when selected. | [Terms and privacy policy links](https://www.worldtides.info/terms) |
| NOAA Tides & Currents | For optional tide predictions when selected, the server sends a search area for nearby stations, then the selected station ID and forecast dates. | [Data disclaimers](https://tidesandcurrents.noaa.gov/disclaimers.html), [privacy](https://tidesandcurrents.noaa.gov/privacy.html) |
| Custom tide service | The HTTPS endpoint chosen by the site administrator receives coordinates and an API key if configured. | Consult the terms and privacy policy for the endpoint you choose. |
| WordPress.org | A server-side plugin directory query for the related-plugin recommendations on the settings page. | [Privacy](https://wordpress.org/about/privacy/) |

For implementation details about caching, maps and administrator diagnostics, see the [technical data-handling notes](CONSENT_API_AUDIT.md).
