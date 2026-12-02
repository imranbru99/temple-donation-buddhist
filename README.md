# Danaalms

Danaalms records a gift to a temple or teacher, the amount, and whether it was given with a named purpose.

![List in Danaalms](docs/screenshots/list.svg)

![Form in Danaalms](docs/screenshots/form.svg)

![Pocket view of Danaalms](docs/screenshots/pocket.svg)

Danaalms is a Buddhism desk for **Temple Donation**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Dana** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Danaalms, that week is not a banner. You open **Dana** and write **Donor** while the date is still true. Danaalms records a gift to a temple or teacher, the amount, and whether it was given with a named purpose.

## Screens

The three pictures are this product. The list shows saved dana rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Donor | `donor_name` | string | written by the steward |
| Given | `given_on` | date | written by the steward |
| Amount | `amount` | decimal | written by the steward |
| Purpose | `purpose` | string | written by the steward |
| Center | `center_name` | string | written by the steward |
| Receipt | `receipt` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Donor.** On the Dana form this is the string a steward fills for Danaalms. A saved example from the seeder looks like: Donor 1.

**Given.** On the Dana form this is the date a steward fills for Danaalms. A saved example from the seeder looks like: 2026-12-02.

**Amount.** On the Dana form this is the decimal a steward fills for Danaalms. A saved example from the seeder looks like: 18.50.

**Purpose.** On the Dana form this is the string a steward fills for Danaalms. A saved example from the seeder looks like: Purpose 1.

**Center.** On the Dana form this is the string a steward fills for Danaalms. A saved example from the seeder looks like: Center 1.

**Receipt.** On the Dana form this is the bool a steward fills for Danaalms. A saved example from the seeder looks like: yes.

**Note.** On the Dana form this is the text a steward fills for Danaalms. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Donor | Given | Amount | Purpose | Center | Receipt | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Donor 1 | 2026-12-02 | 18.50 | Purpose 1 | Center 1 | yes | Notes for note on record 1. |
| Donor 2 | 2026-12-03 | 36.50 | Purpose 2 | Center 2 | no | Notes for note on record 2. |
| Donor 3 | 2026-12-04 | 54.50 | Purpose 3 | Center 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Dana can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts dana rows and circle.
3. Open **Dana**. Edit a seeded row or create one.
4. Fill Donor, Given, Amount, Purpose, Center, Receipt, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Danaalms does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `dana_gifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Given** falls due.
- Let two people edit the same Danaalms row without overwriting each other’s last note.
- Keep a weekly digest that lists open dana rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

