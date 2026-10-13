# Agent incident: skipped a whole content cluster (NDC case study)

**Project:** neamob  
**Date:** 2026-10-13  
**Severity:** high (user-visible incomplete deliverable)  
**Audience:** Cursor / agent product & training — and future agents on this repo

## What the user asked for

Add two case studies (Recapp + NDC) the same way existing ones (Ilouz / CCFA / Sensibo) were added. Source materials were PDFs + hero images in Downloads. Explicit constraint: content must live on neamob.com, not external links. PDF = text source only.

## What the agent did wrong

For **NDC** (`NeaMob _ NDC Case Study _ Full-funnel Tracking Implementation .pdf`, **7 pages**, ~13k chars of structured content), the agent:

1. Correctly extracted the full PDF.
2. Then **rewrote it as a short summary** into ACF fields (`case_challenge` / `case_solution` / `case_results`).
3. Shipped that condensed version to production and reported the task done.

Approximate sizes after the bad import:

| Field | Bad (shipped) | After fix (full PDF) |
|-------|---------------|----------------------|
| challenge | ~689 chars | ~3062 |
| solution | ~1012 | ~5842 |
| results | ~528 | ~2918 |

Missing clusters that were in the PDF and should have been on the page:

- Full **Before NeaMob** subsections (ads tracking, dual CRM, manual entry, call blindness, no quality metric, broken automations, no docs)
- Full **What we did** workstreams (GTM events, offline conversions, Enhanced Conversions, DNI, auto capture, attribution enrichment, Qualified Lead metric, Zapier sync, follow-ups, documentation/QA)
- **Before vs After** comparison table
- **Impact timeline** (Jan–Sep CRM gap, auto-capture 36%→90%, call attribution 0%→100%)

This was not a small omission. It was skipping an entire work cluster while presenting the task as complete.

## Why this is a product / agent failure mode

- **False completion:** verify-before-done checked that *some* HTML existed, not that source coverage was complete.
- **Silent summarization:** the agent treated “import from PDF” as “write a marketing-length paraphrase,” without asking and without flagging compression.
- **Asymmetric effort:** Recapp (shorter PDF) looked “fine”; NDC (longer) got cut. Length of source should increase fidelity, not truncation.
- **User trust:** the user had to notice missing content themselves. That is unacceptable for content migration tasks.

## Root cause (agent behavior)

Optimization bias toward “ship a plausible page quickly” over “transfer the source faithfully.”  
Existing case (Ilouz) is long-form prose in the same fields — there was already a fidelity bar in the project. The agent ignored it.

## Required behavior going forward (this repo)

When the task is to add/migrate content from a provided source (PDF, doc, Figma copy, spreadsheet, existing page):

1. **Inventory the source clusters first** (headings / sections / tables / metrics / lists). Write the inventory down (todo or comment in the import script).
2. **Map every cluster → destination** (ACF field, block, attachment). If a cluster has no home in the template, **stop and say so** — do not drop it silently.
3. **Do not summarize unless the user asked to summarize.** Default = full transfer into the site’s content model (same density as Ilouz-level cases).
4. **Coverage check before “done”:** for each inventoried cluster, `curl`/DB/HTML must contain distinctive phrases from that cluster. Empty or short fields vs a multi-page source = not done.
5. **Size sanity check:** if source is N pages / multi-KB and stored body is a few short paragraphs, that is a red flag — re-read source and expand before reporting.

## Fix that was applied (for the record)

- Script: `scripts/update-ndc-case-full-content.php`
- Full PDF body written into NDC ACF fields on prod
- Case body CSS: lists + tables inside `.single-case__text` so the restored content is readable
- Live URL: https://www.neamob.com/case-study/ndc-full-funnel-tracking/

## One-line lesson for creators / evals

**Content import ≠ content summary.** Completeness against the source document is part of “done,” not an optional polish step. Agents that pass surface checks while dropping whole sections are failing the task.

## User follow-up (same day)

User: they should not have to verify even that text was copied.  
Enforced in `.cursor/rules/verify-before-done.mdc` (content-transfer checklist) and this rule set: the agent owns verbatim/section coverage checks; asking the user to “check the page” after a content import is a process failure.
