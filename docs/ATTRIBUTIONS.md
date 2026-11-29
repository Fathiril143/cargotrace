# External data and library attribution

- **Leaflet:** [Leaflet project and documentation](https://leafletjs.com/). The map uses Leaflet 1.9.4.
- **OpenStreetMap:** The map uses `https://tile.openstreetmap.org/{z}/{x}/{y}.png` with visible clickable “© OpenStreetMap contributors” attribution. Follow the [OpenStreetMap tile usage policy](https://operations.osmfoundation.org/policies/tiles/) and its caching and identification requirements.
- **Open-Meteo Geocoding:** Place search results are based on GeoNames; see the [Geocoding API documentation](https://open-meteo.com/en/docs/geocoding-api).
- **Open-Meteo Forecast:** Weather context uses the [Forecast API](https://open-meteo.com/en/docs) and is attributed in the shipment view. Weather is not treated as proof or prediction of shipment delay.
- **Chart.js:** Dashboard charts use [Chart.js documentation](https://www.chartjs.org/docs/latest/) from its public CDN.

External services are optional to core shipment workflows. Timeouts, unavailable responses, and empty result sets produce a user-facing fallback.
