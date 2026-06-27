# Activity Diagram

## Order Placement Activity

Shows the complete flow of activities when a customer places an order, including the server-side processing logic.

```mermaid
flowchart TD
    Start([Customer visits Order Form]) --> LoadProducts
    LoadProducts[PHP fetches all products\nSELECT * FROM products] --> RenderForm
    RenderForm[Render order form\nwith product checkboxes] --> CustomerFills

    CustomerFills[Customer selects products\nand fills in details] --> Submit

    Submit[Customer clicks Place Order\nPOST to order_submit.php] --> ValidateSelection

    ValidateSelection{Any products\nselected?} -->|No| ShowError1[Show: Select at least one product]
    ValidateSelection -->|Yes| LoopStart

    LoopStart[For each selected product ID] --> FetchProduct
    FetchProduct[SELECT price, expiry_date\nWHERE id = ? prepared] --> CheckExpiry

    CheckExpiry{Product expired?\nexpiry_date < today} -->|Yes| SkipProduct[Skip this product\nAdd to error messages]
    CheckExpiry -->|No| ComputeTotal

    ComputeTotal[Compute total_price\n= price × quantity] --> InsertOrder

    InsertOrder[INSERT INTO orders\nbind_param isidssss\n8 parameters] --> InsertSuccess

    InsertSuccess{Insert\nsucceeded?} -->|No| RecordError[Record DB error]
    InsertSuccess -->|Yes| MarkInserted[Mark anyInserted = true]

    SkipProduct --> NextProduct
    RecordError --> NextProduct
    MarkInserted --> NextProduct

    NextProduct{More products\nto process?} -->|Yes| LoopStart
    NextProduct -->|No| CheckAnyInserted

    CheckAnyInserted{anyInserted\n= true?} -->|Yes| Redirect[Redirect to thankyou.php]
    CheckAnyInserted -->|No| ShowErrors[Show error page\nwith reason list]

    Redirect --> ThankYou([Order Confirmation Page])
    ShowErrors --> CustomerFills
    ShowError1 --> CustomerFills
```

---

## Admin Product Management Activity

```mermaid
flowchart TD
    AdminLogin([Admin Logs In]) --> Dashboard
    Dashboard[View Admin Dashboard] --> ClickProducts

    ClickProducts[Click Products card] --> ViewProducts
    ViewProducts[view_products.php\nSELECT * FROM products] --> Choice

    Choice{Admin action?}

    Choice -->|Add New| AddForm[add_products.php\nRender empty form]
    AddForm --> FillAdd[Admin fills name, price, expiry]
    FillAdd --> InsertProduct[INSERT INTO products\nbind_param sds]
    InsertProduct --> BackToList[Show success → Back to Products]

    Choice -->|Update| GetProduct[update_products.php?id=X\nSELECT WHERE id=? to prefill]
    GetProduct --> FillUpdate[Admin edits fields]
    FillUpdate --> UpdateProduct[UPDATE products SET...\nWHERE id=? bind_param sssi]
    UpdateProduct --> BackToList

    Choice -->|Delete| DeleteProduct[delete_products.php?id=X\nDELETE WHERE id=?\n cast id as int first]
    DeleteProduct --> ShowResult[Show success/error card]
    ShowResult --> BackToList

    BackToList --> ViewProducts
```
