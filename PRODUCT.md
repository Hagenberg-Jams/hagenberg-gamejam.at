# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Four audiences, all confirmed by the maintainer:

- **Participating students** of the University of Applied Sciences Upper Austria, Hagenberg Campus. Before and during the jam they look up dates and rules, register a team, wait for the topic and submit their game. Afterwards they show their own game to others.
- **Friends, family and alumni.** They browse the games of a year, look at screenshots, download and play games, and take part in the people's choice voting.
- **Prospective students.** For them the site is a showcase of the Department of Digital Media: what students make in 36 hours.
- **Sponsors and press.** They want to see what the jam is, how long it has run and who supports it.

## Product Purpose

The website of the Hagenberg Game Jam, a recurring 36-hour game jam held in December at the Hagenberg Campus and organised by the Department of Digital Media. It does two jobs:

1. **Run the current jam:** dates, rules, team registration, the timed release of the topic, voting and awards.
2. **Keep the archive:** every game of every jam since 2011, with description, team, screenshots, controls and downloads, plus pages for the people who made them.

Success means that a participant finds what they need for the jam without asking the organisers, and that a visitor can find a game, understand what it is and download it.

## Positioning

A complete public archive of one university's game jam since 2011, kept by its organisers: every game stays downloadable, and every participant has a page that lists the games they worked on over the years.

## Operating Context

- The jam runs on a weekend before the Christmas holidays in the university's computer labs, accompanied on a Discord server. The topic is announced the evening before. Winners are chosen by jury and people's choice, and an award ceremony follows in January.
- Games compete in categories and can win awards. The categories and awards differ by year.
- Participants use the site on lab PCs and laptops during the jam. Visitors who follow a shared link to a game often arrive on a phone.
- Organisers maintain the content as YAML files and images in this repository. Every push to `main` goes live.
- After a jam the organisers add the games from the teams' submissions (README, screenshots, builds).

## Capabilities and Constraints

- Static site built with HydePHP and the shared Jam Engine (`vendor/hagenberg-jams/jam-engine`), hosted on Cloudflare Pages. Views, styles and scripts come from the engine. A change to the look is made in the engine, or as a view override in `resources/views/`, and the engine also serves the other Hagenberg jams, so it must stay free of content that is specific to one jam.
- Public URLs must stay stable: `/YYYY`, `/YYYY/<slug>`, `/people`, `/person/<slug>`, `/media/...` and `/games/YYYY/...`.
- Site copy is in English.
- Light and dark mode are both supported.
- The texts and images of a game come from the teams. Their length, quality and format vary a lot: long team names, portrait screenshots, small images, games for a single platform.
- **Old years count as much as the newest one.** A year from 2011 must look and work as well as the latest, also with small or missing images.
- A jam's topic never appears before its release time.
- Game downloads are ZIP files served from a separate file host.
- Terminology: jam, game (project), team, category, award, winner, topic, people's choice.

## Brand Commitments

- Name: Hagenberg Game Jam. Tagline: "Developing Games In No Time Since 2011".
- Logo in a dark and a light version: `hagenberg_game_jam_logo_black.svg`, `hagenberg_game_jam_logo_white.svg`.
- Brand colour set per jam site through `--jam-primary-50` to `--jam-primary-950` in `resources/assets/app.css`.
- The site must stay clearly recognisable as an event of the University of Applied Sciences Upper Austria, Department of Digital Media.

## Evidence on Hand

- Games of 15 jams, 2011 to 2026 (no jam in 2021): `_data/projects/YYYY.yaml`, images in `_media/YYYY/`.
- Jam metadata: `_data/jams/YYYY.yaml`.
- Home page copy, history of the jam, gallery photos and sponsors: `_data/homepage.yaml`, `_media/`.
- Rules: `_data/rules.yaml`.
- No testimonials, visitor numbers or press quotes are on hand. Do not invent any.

## Product Principles

1. **The games lead.** The site exists to show what the teams made. Its own chrome stays behind their artwork.
2. **Every year is first class.** The archive is the product, so a design must hold for the oldest and thinnest entries as well as the newest.
3. **Content arrives as it is.** Teams write the texts and take the screenshots. The design has to cope with whatever they hand in.
4. **No questions to the organisers.** Dates, rules, registration and topic must be findable by a first-year student without help.
5. **A university event.** It is playful, because it is a game jam, but it stays credible as part of the university.

## Accessibility & Inclusion

WCAG 2.2 AA is the binding standard: contrast, keyboard operation and screen reader support, in light and dark mode.
