# Suhurlog

Suhurlog records a fasting day, the suhur time, the iftar time, and whether the fast was kept or owed as qada.

![List in Suhurlog](docs/screenshots/list.svg)

![Form in Suhurlog](docs/screenshots/form.svg)

![Pocket view of Suhurlog](docs/screenshots/pocket.svg)

Suhurlog is a Islam desk for **Ramadan Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Ramadan** and **Households**.

## Why it exists now

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Suhurlog, that week is not a banner. You open **Ramadan** and write **Day** while the date is still true. Suhurlog records a fasting day, the suhur time, the iftar time, and whether the fast was kept or owed as qada.

## Pictures

The three pictures are this product. The list shows saved ramadan rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Day | `day_label` | string | written by the steward |
| Date | `fast_on` | date | written by the steward |
| Suhur | `suhur_time` | string | written by the steward |
| Iftar | `iftar_time` | string | written by the steward |
| Fast kept | `kept` | bool | written by the steward |
| Owed as qada | `qada` | bool | written by the steward |
| Household note | `family_note` | text | written by the steward |

**Day.** On the Ramadan form this is the string a steward fills for Suhurlog. A saved example from the seeder looks like: Day 1.

**Date.** On the Ramadan form this is the date a steward fills for Suhurlog. A saved example from the seeder looks like: 2026-12-02.

**Suhur.** On the Ramadan form this is the string a steward fills for Suhurlog. A saved example from the seeder looks like: Suhur 1.

**Iftar.** On the Ramadan form this is the string a steward fills for Suhurlog. A saved example from the seeder looks like: Iftar 1.

**Fast kept.** On the Ramadan form this is the bool a steward fills for Suhurlog. A saved example from the seeder looks like: yes.

**Owed as qada.** On the Ramadan form this is the bool a steward fills for Suhurlog. A saved example from the seeder looks like: yes.

**Household note.** On the Ramadan form this is the text a steward fills for Suhurlog. A saved example from the seeder looks like: Notes for household note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Day | Date | Suhur | Iftar | Fast kept | Owed as qada | Household note |
| --- | --- | --- | --- | --- | --- | --- |
| Day 1 | 2026-12-02 | Suhur 1 | Iftar 1 | yes | yes | Notes for household note on record 1. |
| Day 2 | 2026-12-03 | Suhur 2 | Iftar 2 | no | no | Notes for household note on record 2. |
| Day 3 | 2026-12-04 | Suhur 3 | Iftar 3 | yes | yes | Notes for household note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Ramadan can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts ramadan rows and households.
3. Open **Ramadan**. Edit a seeded row or create one.
4. Fill Day, Date, Suhur, Iftar, Fast kept, Owed as qada, Household note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Suhurlog does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `ramadan_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Suhurlog row without overwriting each other’s last note.
- Keep a weekly digest that lists open ramadan rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

