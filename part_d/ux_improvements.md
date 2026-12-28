# Partner properties — two UI improvements

Today a partner opens "Partner properties" and gets one wide table: label, project name, a raw status string, and price. There is no search, no status filter, and no next step. On a phone the table scrolls sideways and columns disappear. Partners ask support which units are still available, and why the page feels unfinished.

## 1. Available-first filter and search

**User problem.** A partner with many units cannot answer "which of mine are still available?" without scanning every row and reading the words `available`, `reserved`, and `sold`. That reading is slow, and a raw string is easy to miss in a long list. Support gets the question because the page does not help them answer it.

**Proposed change.** Put two controls above the table. A status control defaults to Available, with the other choices All, Reserved, and Sold, plus a count on each choice. A search box matches the unit label and the project name as the partner types. The list updates in place. The heading under the controls states the result in a sentence, for example "3 available units." Empty results say "No available units match that search" and offer a control to clear the filter. The page address keeps the status and the search text, so a partner can refresh or send the link to a colleague.

**Trade-offs.** This is a small front-end change if the API can already filter by partner, and a slightly larger one if status has to be added as a query parameter. Defaulting to Available changes what a partner sees on the first visit: sold units are one click away, but they are no longer the first thing on screen. I would not yet add saved views, exports, or a bulk status change. Those are separate jobs, and a wrong bulk action is worse than a long list.

```
+------------------------------------------------------------------+
| Partner properties                                                |
| [ Available v ]  [ Search label or project...          ]           |
| 3 available units                                                 |
+------------------------------------------------------------------+
| Label      | Project            | Status     | Price              |
| Lot 12     | Ridge Estate       | Available  | $520,000.00        |
| ...        |                    |            |                    |
+------------------------------------------------------------------+
```

## 2. Status as a label, and a stacked card on a narrow screen

**User problem.** `available` and `reserved` look alike in a dense table, so a partner can misread a unit and call support. On a phone, horizontal scrolling hides the status or the price with no hint that more columns exist. The page then feels broken rather than just compact.

**Proposed change.** Replace the raw status text with a short label and a distinct colour and shape: Available, Reserved, Sold. The colour is not the only signal. The word stays, so the state is clear without relying on colour alone. Below a narrow width, stop using a table. Show one card per unit: label and status on the first line, project name and price on the second. The same filter and search from the first improvement stay above the cards. Nothing new appears in the data. The layout is the only change.

**Trade-offs.** Cards use more vertical space, so a partner scrolls further on a phone. That is the point: every field stays visible without a sideways scroll. A desktop user keeps the table, so the dense view they already know does not move. I would not redesign the rest of the portal, add photos, or change how a status is updated in this pass. Colour contrast has to be checked against the existing theme before release, including a grayscale pass, because colour alone must not carry the status.

```
(narrow viewport)
+---------------------------+
| Lot 12     [ Available ]  |
| Ridge Estate  $520,000.00 |
+---------------------------+
| Apt 101    [ Reserved  ]  |
| Sunset...     $485,000.00 |
+---------------------------+
```