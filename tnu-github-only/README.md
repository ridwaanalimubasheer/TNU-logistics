# TNU Logistics (GitHub-only version)

Upload everything in this folder to the repo, keeping the folder structure. Delete the api folder from the repo, because this version doesn't use it.

- live/shipments.json: the shipment routes. Add each shipment with its start and end coordinates.
- live/locations.json: the active tracking codes. The driver page writes it. Don't edit it by hand.
- driver.html: the driver page. The driver enters a GitHub token once. It's saved on that phone only.

Location files are public on GitHub, so anyone who finds a code can see that truck's position. Share codes only with the customer for that shipment.

Keep this a draft until the client approves it in writing.
