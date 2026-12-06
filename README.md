# TNU Logistics app and website (draft for client review)

Do not publish this on the live TNU domain until the client approves it in writing.

## What is included

- index.html: the website, with road, sea and air services, flight tracking, and shipment location.
- manifest.json and icon.svg: let phones install the site as an app (Add to Home Screen).

## Putting it online

Upload all three files to the same folder on an HTTPS host. Installing as an app needs HTTPS.

## Making an Android APK

This package doesn't include an APK file. After the site is online over HTTPS, you can turn it into one:

1. Go to pwabuilder.com and enter the site's address.
2. Choose Android and download the generated package.
3. Install it with the client's Google Play developer account, or share the APK file directly.

## Before launch

- Replace the placeholders [Phone number], [Email address], and [Office address].
- Replace the text logo with the client's logo, and check the services against what TNU offers.
- Connect the contact button to the client's real email or form.

## Live data

Flight tracking and shipment location both use simulated data.

- Flights: connect a flight data API such as AviationStack or FlightAware AeroAPI.
- Shipments: vehicles need GPS devices or a driver app. The driver must agree to share location. Send positions to a server, and have the page read them from there. Never put API keys in the page.

Customers should see only the status of their own shipment. Don't show drivers' or other people's live locations on a public page.
