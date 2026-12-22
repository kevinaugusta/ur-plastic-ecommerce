# Functional Testing and Project Scope

The original E-Business report describes staged testing of the main customer and administrative workflows. The following table is a public summary of that reported scope and the intended behavior. PHP syntax was checked on the sanitized source copy; no new functional, database or browser tests were executed, and no pass rate is claimed.

| Scenario | Expected behavior described by the project |
| --- | --- |
| Registration/sign-in | Validate input and grant access when valid; prompt for correction otherwise. |
| Catalog search and category filter | Display products matching the selected criteria. |
| Add to cart | Update cart items and allow the customer to continue shopping or proceed to checkout. |
| Regular checkout | Validate order and shipping details before moving to payment. |
| Bulk order | Follow the bulk request flow when minimum order criteria are met; validate the form. |
| Simulated payment | Record the simulated outcome; invalid payment leaves an order pending. |
| Admin product actions | Validate submitted product attributes and update the catalog after successful add/edit/delete actions. |
| Order status update | Move a validated order to processing and then shipping; record shipment details and display status. |

## Security and deployment boundaries

The coursework discusses secure account management, access restrictions, HTTPS, password handling, backups, monitoring and future infrastructure protection. These are design considerations rather than verified production controls. The original application was a prototype, with simulated QRIS and virtual-account payments. This repository does not include credentials, SQL dumps, customer records, payment identifiers, or local development settings. The included environment template and seed data are for a local demonstration only. No production deployment or security audit has been performed.
