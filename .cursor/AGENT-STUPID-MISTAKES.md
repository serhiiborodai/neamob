# Список тупорылых косяков агента (neamob)

Живой лог. Каждая запись = баг, который пользователь увидел раньше агента, или «готово» с поломанным layout/контентом. Перед сдачей — сверяй с этим списком.

---

## 2026-10-15 — portfolio-gallery не из админки (проёбанный приоритет)

**Задача (первоочередная):** слайдер `.portfolio-gallery` на `/portfolio/` должен редактироваться из WP admin (добавление / правка / порядок).

**Что было:** редизайн `page-portfolio-v2.php` читал только `assets/images/portfolio-redesign/gallery-data.json`. Метабоксы Static/Video/UGC существовали, но пустые и не подключены к v2.

**Фикс:** `inc/portfolio-gallery-cms.php` — meta `_neamob_portfolio_gallery_v2`, metabox на странице Portfolio, импорт JSON → Media Library (`wp neamob portfolio-gallery import`), фронт с fallback на JSON если meta пустая. `gallery-data.json` не трогать — страховка.

---

## 2026-10-15 — service hero CTA уехали вправо

**Задача:** рядом с Let's Chat добавить See our portfolio (как на главной, tertiary-inverse).

**Что сделал агент:** перенёс legacy `margin-left: auto` с одиночной `.service-hero__btn` на обёртку `.service-hero__actions` «чтобы сохранить прежнее выравнивание».

**Результат:** обе кнопки прижаты к правому краю текстовой колонки / контейнера. На скрине главной и по смыслу задачи кнопки слева под текстом.

**Правильно:** group CTA = `display:flex; gap; margin-left:0` под title/subtitle. Не тащить `margin-left:auto` с legacy single-button, если референс (главная / Figma) — слева.

**Проверка, которую надо было сделать до «готово»:** Playwright/CDP — `actions.left ≈ subtitle.left` (±8px), не `actions.right ≈ container.right`.

**Фикс:** убрать `margin-left: auto` с `.service-hero__actions` в `_service.scss` и `_common.scss`.

---

## Ранее (см. отдельные incident)

- **2026-10-13** — пропуск кластеров контента NDC (суммаризация вместо полного переноса PDF): `.cursor/AGENT-INCIDENT-content-cluster-skip.md`
