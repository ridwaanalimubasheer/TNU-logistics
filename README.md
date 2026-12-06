# TNU Logistics live site (draft for client review)

Do not publish on the live TNU domain until the client approves it in writing.

## Files
- index.html: the website, with flight tracking and shipment location.
- driver.html: the page drivers open on their phones to share location.
- api/: server code (PHP). Needs PHP 7.4 or newer and HTTPS hosting.
- manifest.json and icon.svg: let phones install the site as an app.

## Setup
1. Put the flight data API key in api/config.php. Flight data services usually need a paid plan for HTTPS.
2. Change the driver tokens in api/config.php, one per driver.
3. Add each shipment to api/data/shipments.json, for example:
   {"TNU40215": {"from": "Sharjah", "to": "Riyadh", "fromLat": 25.35, "fromLon": 55.4, "toLat": 24.7, "toLon": 46.7}}
4. Upload everything to one folder on an HTTPS host.
5. Give each driver the driver.html link with their token.

## Privacy
- Driver locations are sent only while the driver's page is open and sharing is on.
- Customers see only the shipment they look up, and only its last reported position.
- Tell drivers and customers about location sharing before you start.

## Notes
- api/data holds stored positions. Apache blocks it from the web through .htaccess. On nginx, block that folder in the server config.
