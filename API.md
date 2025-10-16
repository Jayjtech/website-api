# WCT API Integration Guide

All routes are namespaced under `/api`. Unless indicated, responses use JSON format.

## Prerequisites
- Run migrations: `php artisan migrate`
- Seed the default admin: `php artisan db:seed`
- Environment variables of interest:
  - `APP_NAME` (used in outgoing emails)
  - `COMPANY_EMAIL` (fallback recipient for coverage requests; defaults to `admin@klord.com`)
  - `ADMIN_EMAIL` / `ADMIN_PASSWORD` (credentials for the seeded admin account; defaults to `admin@wct.com` / `Admin@123456`)
  - `JWT_SECRET` (optional; hashes JWT tokens. Falls back to `APP_KEY` when unset)

## Response Envelope
Successful responses generally follow:
```json
{
  "status": "success",
  "message": "...", // optional
  "data": { ... }    // optional
}
```
Validation errors return HTTP 400 with `status: "error"` and a concatenated validation message. Authentication failures return HTTP 401 with `status: "error"`.

---

## Admin Authentication
### POST /api/admin/login
Authenticates the seeded admin user and returns a JWT token (valid 3600 seconds).

**Body**
```json
{
  "email": "admin@example.com",
  "password": "Secret123"
}
```

**Sample response**
```json
{
  "status": "success",
  "token": "eyJhbGciOi...",
  "expires_in": 3600
}
```

### POST /api/admin/reset-password
Requires a Bearer token from the login endpoint. Verifies the old password before setting the new password.

**Headers**: `Authorization: Bearer <token>`

**Body**
```json
{
  "old_password": "Secret123",
  "new_password": "NewSecret456"
}
```

**Sample response**
```json
{
  "status": "success",
  "message": "Password updated successfully."
}
```

---

## Coverage Requests
### POST /api/coverage-request
Creates a coverage request and emails the operations team.

**Body fields**
- `full_name` (string, required)
- `email` (string, required, RFC-compliant)
- `phone` (string, optional; digits, spaces, `+`, `-`, parentheses; 7–20 chars)
- `state` (string, required)
- `coverage_type` (string, required)
- `preferred_time` (string, optional)
- `status` (string, response only; defaults to `new`)

**Sample request**
```bash
curl -X POST https://example.com/api/coverage-request \
  -H "Content-Type: application/json" \
  -d '{
        "full_name": "Jane Doe",
        "email": "jane@example.com",
        "phone": "+1 555 123 4567",
        "state": "CA",
        "coverage_type": "Life",
        "preferred_time": "Tue 2:00 PM"
      }'
```

**Success response**: HTTP 201 with confirmation message.

### GET /api/coverage-requests
Returns the newest coverage requests first. Each item includes `id`, payload fields, and timestamps.

### PATCH /api/coverage-requests/{id}/status
Updates a coverage request status.

**Body fields**
- `status` (string, required; one of `new`, `processed`, `rejected`)

**Success response**: HTTP 200 with the refreshed record.

---

## Contact Messages
### POST /api/contact
Stores a contact message and emails the sender an acknowledgement.

**Body fields**
- `name` (string, required)
- `email` (string, required)
- `message` (string, required)

### GET /api/contact-messages
Lists contact submissions newest-first.

---

## Become an Agent
### POST /api/become-an-agent
Registers an agent application. The applicant receives a confirmation email.

**Body fields**
- `first_name` (string, required)
- `middle_name` (string, optional)
- `last_name` (string, required)
- `gender` (string, optional)
- `ssn` (string, required, unique)
- `date_of_birth` (date string, required; ISO recommended)
- `email` (string, required, unique)
- `password` (string, required, min 8 chars)
- `cell_phone` (string, required; digits, spaces, `+`, `-`, parentheses; 7–20 chars)
- `address` (string, required)
- `address_2` (string, optional)
- `city` (string, required)
- `state` (string, required)
- `zipcode` (string, required)
- `recruiter` (string, optional)
- `status` (string, response only; defaults to `new`)

**Response**: HTTP 201 with stored record (`password` excluded).

### GET /api/become-an-agent
Lists agent applications newest-first.

### PATCH /api/become-an-agent/{id}/status
Updates an agent application status.

**Body fields**
- `status` (string, required; one of `new`, `processed`, `rejected`)

**Success response**: HTTP 200 with the refreshed record.

---

## Newsletter
### POST /api/subscribe-to-newsletters
Subscribes a user to the newsletter.

**Body fields**
- `name` (string, required)
- `email` (string, required)

Returns success message on 200; `warning` status when already subscribed.

---

## Legacy Routes (Disabled)
The following commented routes exist but are currently disabled in `routes/api.php`: `/get-started`, `/live-chat`, `/apply-for-job`. Ensure they remain commented unless intentionally re-enabled.

---

## Testing
- Run `php artisan test` after integrating changes to ensure baseline feature tests still pass.
