# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Adopters**: people looking for a pet. They browse animals by category, filter by what fits their home, and send an adoption request to whoever listed the animal.
- **Listers**: anyone with an account (individuals rehoming a pet, small shelters). They post animals with photos and details and approve or decline adoption requests.
- **Vets**: register as a vet, publish a clinic profile and a list of services with prices, and accept or decline appointment requests from pet owners.

## Product Purpose

Tailmates is a pet adoption marketplace: find an animal, list one that needs a home, and find a vet. Success is an animal moving from "available" to "adopted" through an approved request, and owners getting a vet appointment accepted. Built as a school project.

## Positioning

Adoption and aftercare in one place: the same site where you adopt an animal lists the vets who can look after it.

## Operating Context

- Browsing is public; listing, requesting adoption and booking vets require an account.
- Roles: regular user (adopter and lister in one) and vet.
- Adoption request lifecycle: pending → approved / declined. Approving marks the animal adopted.
- Vet booking lifecycle: pending → accepted / declined.

## Capabilities and Constraints

- Laravel 13 + Blade + Bootstrap 5.3 (themed via CSS variables in resources/css/app.css), MySQL, run through Laravel Sail (Docker) inside Ubuntu WSL2.
- Prices (adoption fees, vet services) are displayed only; payment happens offline. No payment gateway.
- English only.

## Brand Commitments

Name: Tailmates (chosen by Claude at the user's request: "catchy").

## Evidence on Hand

No real animals, shelters, vets, testimonials or statistics exist. Seed data is clearly demo data; do not present invented counts or reviews as real.

## Product Principles

1. The animal comes first: every listing leads with the animal's photo, name and the facts an adopter needs.
2. Requests, not transactions: adoption and appointments are conversations the lister or vet approves.
3. Filter to fit: category, size, age and location are the main ways to narrow down.
