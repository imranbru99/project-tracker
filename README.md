# Jobtrack

Jobtrack names a project, the client, the status, and the date it should end.

![List of Project Tracker records in Jobtrack](docs/screenshots/list.svg)

![New Projects form in Jobtrack](docs/screenshots/form.svg)

![Pocket view of Jobtrack](docs/screenshots/pocket.svg)

Jobtrack is the Project Tracker for a person in Busan. The only working list in the admin is **Projects**. Records live in `tracked_projects`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Jobtrack when they need project written down before the day moves on. Jobtrack names a project, the client, the status, and the date it should end. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Projects, and add a row. Each row is one project tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Jobtrack screens, not a shared mock. The list shows saved rows. The form shows a new projects entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Project, Client, Status, Should end.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Project | `project` | string | free value |
| Client | `client` | string | free value |
| Status | `status` | select | open, paused, done |
| Should end | `end_on` | date | free value |

- **Project** (`project`) is the string a person fills when they are working in Jobtrack. On the Projects screen it is not optional decoration. Example: Project 1.
- **Client** (`client`) is the string a person fills when they are working in Jobtrack. On the Projects screen it is not optional decoration. Example: Client 1.
- **Status** (`status`) is the select a person fills when they are working in Jobtrack. On the Projects screen it is not optional decoration. Example: open.
- **Should end** (`end_on`) is the date a person fills when they are working in Jobtrack. On the Projects screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Project | Client | Status | Should end |
| --- | --- | --- | --- |
| Project 1 | Client 1 | open | 2026-12-02 |
| Project 2 | Client 2 | paused | 2026-12-03 |
| Project 3 | Client 3 | done | 2026-12-04 |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many projects rows exist.
3. Open **Projects**.
4. Create a row. Start with **Project**.
5. Fill Client, Status, Should end.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Jobtrack does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project tracker.

## Road ahead

- Export the `tracked_projects` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Client** falls due.
- Let two people share one Jobtrack login without overwriting each other's last edit.
- Add a quiet weekly email that lists open projects rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

