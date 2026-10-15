# Список тупорылых косяков агента (neamob)

Живой лог. Каждая запись = баг, который пользователь увидел раньше агента, или «готово» с поломанным layout/контентом. Перед сдачей — сверяй с этим списком.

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
