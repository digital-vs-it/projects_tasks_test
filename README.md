# Projects & Tasks Test Assignment

Project and task manager built as:

- Backend: Laravel API in [`test_backend`](test_backend)
- Frontend: Vue 3 + Vite SPA in [`test_frontend`](test_frontend)
- Database: MariaDB

## Implemented

### Backend

- Registration, login, logout, current user endpoint
- Roles: `admin`, `member`
- Access control:
  - admin sees and manages all projects
  - project owner can edit/delete own projects
  - members can work only inside projects where they are participants
- Models and relations:
  - `User`
  - `Project`
  - `Task`
  - `Comment`
  - `project_user` pivot for project members
- API features:
  - search
  - sorting
  - filtering
  - pagination
- Form Request validation with custom messages
- Policies for `Project` and `Task`
- API Resources for projects, tasks, comments
- Seed data and focused feature tests

### Frontend

- Auth pages: `/login`, `/register`
- Projects page with search, sorting, pagination, create/edit/delete
- Project details page with task list, filters, pagination, create/edit/delete
- Task details page with task edit form, comments list, add comment
- Pinia auth store with token persistence
- Axios interceptors with redirect to `/login` on `401`
- Simple responsive Tailwind UI

## API Notes

Main routes:

- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET /api/users`
- `GET /api/projects`
- `POST /api/projects`
- `GET /api/projects/{id}`
- `PUT /api/projects/{id}`
- `DELETE /api/projects/{id}`
- `GET /api/projects/{id}/tasks`
- `POST /api/projects/{id}/tasks`
- `GET /api/tasks/{id}`
- `PUT /api/tasks/{id}`
- `DELETE /api/tasks/{id}`
- `GET /api/tasks/{id}/comments`
- `POST /api/tasks/{id}/comments`

## Demo Accounts

After `migrate --seed`:

- `admin@example.com` / `password`
- `member@example.com` / `password`
- `owner@example.com` / `password`

## Run Backend

From [`test_backend`](test_backend):

```bash
composer install
php artisan migrate --seed
php artisan serve
```

Backend is expected at `http://127.0.0.1:8000`.

## Run Frontend

From [`test_frontend`](test_frontend):

```bash
npm install
npm run dev
```

Frontend runs at `http://127.0.0.1:5173`.

Vite proxies `/api` to `http://127.0.0.1:8000`.

## Tests

From [`test_backend`](test_backend):

```bash
php artisan test
```