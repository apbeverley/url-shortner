# Decisions

## Structure

Trying to conform to SOLID principles as much as possible.

Split into 

- Router - handles routing of a request to the appropriate function.
- Controller – handles the request validating and response from service
- Service - handles the business logic.
- Repository - handles the database requests.
- Response object being returned by the controller.

Wiring is done manually in instead of using DI containers. But it is easy if additional services are added.

## PHP version

Check what NON - EOL version of PHP that needs to be supported and set IDE and composer to this.

## Short codes

Short codes are generated with Sqids, encoding the row's auto-increment id.

This avoids needing indexes and avoids collision with codes that are already in use. These codes are reversible 
and can be used to look up the row's auto-increment id. 

There is a small security risk that someone could guess redirect urls in the system, but that's fine 
as there's no auth or seen advantage to guessing the id.

## Redirects

Redirects use 301 always, including for links with expiry as this is more
cache-friendly.

I understand this means a browser that cached the redirect before expiry
may not re-check after expiry. 

## Routing

Three routes: 
`GET /` - form for creating a short code
`POST /` - create a short code and provide a json response
`GET /{code}` - redirect to the url set

## Frontend

Tailwind via CDN instead of compiling it in then vanilla JS using a post to submit data to the backend.

## Validation

`url` must pass `FILTER_VALIDATE_URL` 

`expiry_date`, if given, must match `Y-m-d H:i`
and be in the future, validated via `createFromFormat()` to avoid warnings on bad input.

## If the tech wasn't specified

I would look at using a headless adding it as a worker at the edge of the network.