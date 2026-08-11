# AGENTS.md — ZAZA Supply Chain Management System

Cross-tool context file (read by Codex, Antigravity, Cursor). Load this before starting any task. Do not restate or ask the user to repeat this information.

## 1. Project Overview

ZAZA is a mid-size fashion retail store digitizing its supply chain: inventory tracking, purchase requests, purchase orders, budget control, goods receiving, and shipment to stores. Previously all manual (stock shortages not detected in time, no PO status tracking, no budget control, unsynced inventory data).

## 2. Tech Stack

- **Backend:** Laravel (Controllers, Services, Middleware)
- **Frontend:** Blade templates + Bootstrap
- **Data:** Eloquent ORM + MySQL
- **Architecture:** Presentation → Business (Controllers/Services/Middleware) → Data (Eloquent/MySQL). Monolith, not a separate API — do not introduce a separate frontend framework or API-only structure unless explicitly asked.

## 3. Roles (canonical values — use exactly these strings in DB/code)

- `Admin`
- `Warehouse Staff`
- `Procurement & Finance Officer`
- `Supplier`

Do not use shorthand variants like "Procurement", "Finance", "Warehouse Manager", etc. as stored values — those are informal labels only, not role identifiers.

## 4. Database Schema (source of truth)

### roles
| Field | Type | Notes |
|---|---|---|
| role_id | BIGINT | PK |
| role_name | ENUM | see Section 3 |

### users
| Field | Type | Notes |
|---|---|---|
| user_id | BIGINT | PK |
| role_id | BIGINT | FK -> roles |
| name | VARCHAR | |
| email | VARCHAR | unique, login |
| password | VARCHAR | bcrypt hash |
| status | ENUM | Active / Inactive |

### categories
| Field | Type | Notes |
|---|---|---|
| category_id | BIGINT | PK |
| category_name | VARCHAR | |

### products
| Field | Type | Notes |
|---|---|---|
| product_id | BIGINT | PK |
| category_id | BIGINT | FK -> categories |
| supplier_id | BIGINT | FK -> suppliers (default supplier) |
| name | VARCHAR | |
| stock | INT | current stock, never negative (BR01) |
| reorder_point | INT | minimum stock threshold |
| unit_price | DECIMAL | |
| status | ENUM | Active / Inactive |

### suppliers
| Field | Type | Notes |
|---|---|---|
| supplier_id | BIGINT | PK |
| user_id | BIGINT | FK -> users (Supplier's login account, used to Confirm/Reject PO) |
| company_name | VARCHAR | |
| phone | VARCHAR | |
| email | VARCHAR | |

### purchase_requests
| Field | Type | Notes |
|---|---|---|
| request_id | BIGINT | PK |
| requested_by | BIGINT | FK -> users (Warehouse Staff only, BR02) |
| request_date | DATETIME | |
| status | ENUM | Pending / Reviewed / Converted / Cancelled |

### purchase_request_items
| Field | Type | Notes |
|---|---|---|
| request_item_id | BIGINT | PK |
| request_id | BIGINT | FK -> purchase_requests |
| product_id | BIGINT | FK -> products |
| quantity | INT | |

### purchase_orders
| Field | Type | Notes |
|---|---|---|
| po_id | BIGINT | PK |
| request_id | BIGINT | FK -> purchase_requests |
| approved_by | BIGINT | FK -> users (Procurement & Finance Officer) |
| budget | DECIMAL | estimated cost of this PO |
| status | ENUM | Draft / PendingApproval / Approved / Rejected / Sent / Confirmed / RejectedBySupplier / Completed |

### purchase_order_items
| Field | Type | Notes |
|---|---|---|
| po_item_id | BIGINT | PK |
| po_id | BIGINT | FK -> purchase_orders |
| product_id | BIGINT | FK -> products |
| quantity | INT | |
| price | DECIMAL | unit price at order time |

### goods_receipts
| Field | Type | Notes |
|---|---|---|
| receipt_id | BIGINT | PK |
| po_id | BIGINT | FK -> purchase_orders |
| received_by | BIGINT | FK -> users (Warehouse Staff) |
| date | DATETIME | |

### goods_receipt_items
| Field | Type | Notes |
|---|---|---|
| receipt_item_id | BIGINT | PK |
| receipt_id | BIGINT | FK -> goods_receipts |
| product_id | BIGINT | FK -> products |
| quantity | INT | actual quantity received |

### shipments
| Field | Type | Notes |
|---|---|---|
| shipment_id | BIGINT | PK |
| created_by | BIGINT | FK -> users (Warehouse Staff) |
| status | ENUM | Pending / Completed / Rejected (insufficient stock) |

### shipment_items
| Field | Type | Notes |
|---|---|---|
| shipment_item_id | BIGINT | PK |
| shipment_id | BIGINT | FK -> shipments |
| product_id | BIGINT | FK -> products |
| quantity | INT | |

### budgets (new — supports BR04)
| Field | Type | Notes |
|---|---|---|
| budget_id | BIGINT | PK |
| period | VARCHAR | e.g. "2026-08" |
| allocated_amount | DECIMAL | budget allocated for the period |
| used_amount | DECIMAL | cumulative, incremented when a PO is approved |
| status | ENUM | Active / Closed |

## 5. Business Rules (must be enforced in code, not just UI)

- **BR01** — Stock (`products.stock`) can never go negative.
- **BR02** — Only `Warehouse Staff` can create Purchase Requests.
- **BR03** — A Purchase Order must be internally approved before being sent to the Supplier.
- **BR04** — A Purchase Order can only be created/approved if `budgets.allocated_amount - budgets.used_amount >= po.budget` for the current period.
- **BR05** — Warehouse can only receive goods after the Supplier has confirmed the Purchase Order (`status = Confirmed`).
- **BR06** — Inventory (`products.stock`) automatically increases when `goods_receipt_items` are recorded.
- **BR07** — Inventory automatically decreases when `shipment_items` are recorded.
- **BR08** — System automatically shows a Low Stock Alert when `stock <= reorder_point`.
- **BR10** — System automatically shows an Overstock Alert when `stock > max_stock_capacity` for products with a defined `max_stock_capacity`.
- **BR09** — v1.0 does not send real emails. Rejections/notifications are surfaced only via status changes + in-app UI messages. Email is a Future Improvement, out of scope now.

## 6. Status Flow Summary

- `purchase_requests`: Pending → Reviewed → Converted (PO created) / Cancelled
- `purchase_orders`: Draft → PendingApproval → Approved / Rejected (internal) → Sent → Confirmed / RejectedBySupplier → Completed (after goods_receipts done)
- `shipments`: Pending → Completed / Rejected (if stock insufficient, per Activity Diagram)

## 7. Development Order (do not build out of order — later modules depend on earlier ones)

1. ERD + full database schema/migrations (Section 4)
2. Auth + Roles (login, session, role-based access per Section 3)
3. Product + Supplier CRUD
4. Inventory view + Purchase Request (depends on Product)
5. Purchase Order + Budget check (depends on Purchase Request; enforce BR03/BR04)
6. Goods Receiving + Shipment (depends on confirmed PO; enforce BR05/BR06/BR07)
7. Dashboard (Inventory Summary, Low Stock, POs, Shipments) + Testing

## 8. Conventions / Guardrails

- Do not invent new role names, status values, or table/field names beyond what's listed above — ask or flag instead of guessing.
- Do not implement real email sending in v1.0 (see BR09).
- Any schema change proposed during coding must be reflected back into this file before moving to the next module, so later sessions/tools stay in sync.
- CRUD Matrix (who can do what) is defined per module in the original SDD — respect view-only (👀) vs full CRUD (✅) access per role when building authorization checks.
