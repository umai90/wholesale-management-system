# Flowcharts

---

## 1. Admin Authentication Flowchart

```mermaid
flowchart TD
    Start([User navigates to admin page]) --> CheckSession

    CheckSession{$_SESSION\nadmin_logged_in\n=== true?}

    CheckSession -->|Yes| AccessGranted[Serve admin page content]
    CheckSession -->|No| RedirectLogin

    RedirectLogin[Redirect to admin_login.html] --> ShowLoginForm

    ShowLoginForm[Display login form\nShow error if ?error=1] --> UserInput

    UserInput[Admin enters username\nand password] --> PostLogin

    PostLogin[POST to admin_login.php] --> PrepareQuery

    PrepareQuery[prepare SELECT WHERE username = ?\nbind_param s → execute] --> FetchRow

    FetchRow{Row found\nin admins table?}

    FetchRow -->|No| LoginFailed
    FetchRow -->|Yes| ComparePassword

    ComparePassword{password\nmatches?}

    ComparePassword -->|No| LoginFailed
    ComparePassword -->|Yes| SetSession

    LoginFailed[Redirect to\nadmin_login.html?error=1] --> ShowLoginForm

    SetSession[Set $_SESSION\nadmin_logged_in = true\nusername = row.username] --> RedirectDashboard

    RedirectDashboard[Redirect to admin.php] --> Dashboard

    Dashboard[Admin Dashboard\n5 navigation cards] --> AdminActions

    AdminActions{Admin action}

    AdminActions -->|Products| CRUD[Product CRUD Pages]
    AdminActions -->|Orders| Orders[View Orders]
    AdminActions -->|Sales Chart| Chart[Sales Chart]
    AdminActions -->|Customers| CustomerView[Customer Orders View]
    AdminActions -->|Logout| Logout

    Logout[logout.php\nsession_unset\nsession_destroy] --> RedirectLogin
```

---

## 2. Product Expiry Check Flowchart

Shows how the system validates products before inserting an order.

```mermaid
flowchart TD
    Start([order_submit.php receives POST]) --> GetProducts

    GetProducts[Read $_POST products array\nselected product IDs] --> HasProducts

    HasProducts{Array empty?}
    HasProducts -->|Yes| ErrorNoProducts[Show: No products selected]
    HasProducts -->|No| LoopProducts

    LoopProducts[Take next product ID] --> FetchFromDB

    FetchFromDB[SELECT price, expiry_date\nFROM products WHERE id = ?\nprepared statement] --> Found

    Found{Product\nfound in DB?}
    Found -->|No| SkipMissing[Skip: Product not found]
    Found -->|Yes| CheckExpiry

    CheckExpiry{strtotime expiry\n< time now?}
    CheckExpiry -->|Expired| SkipExpired[Skip: Product is expired\nAdd to error messages]
    CheckExpiry -->|Valid| ComputeTotal

    ComputeTotal[total_price = price × qty\nfrom $_POST qty_id] --> InsertRow

    InsertRow[INSERT INTO orders\n8 columns\nbind_param isidssss] --> InsertOK

    InsertOK{MySQL insert\nsucceeded?}
    InsertOK -->|Yes| MarkInserted[anyInserted = true]
    InsertOK -->|No| DBError[Record DB error]

    SkipMissing --> MoreProducts
    SkipExpired --> MoreProducts
    MarkInserted --> MoreProducts
    DBError --> MoreProducts

    MoreProducts{More products\nin array?}
    MoreProducts -->|Yes| LoopProducts
    MoreProducts -->|No| CheckResult

    CheckResult{anyInserted\n= true?}
    CheckResult -->|Yes| Success[header Location: thankyou.php\nexit]
    CheckResult -->|No| ShowErrors[Render error HTML\nwith $messages list]
```

---

## 3. Customer Order Tracking Flowchart

```mermaid
flowchart TD
    Start([Customer visits /view_order.php]) --> Method

    Method{HTTP\nMethod?}
    Method -->|GET| ShowForm[Render email input form]
    Method -->|POST| GetEmail

    ShowForm --> WaitInput([Customer enters email])
    WaitInput --> GetEmail

    GetEmail[Read $_POST email] --> ValidEmail

    ValidEmail{Email not\nempty?}
    ValidEmail -->|No| ShowForm
    ValidEmail -->|Yes| RunQuery

    RunQuery[prepare SELECT * FROM orders\nWHERE email = ?\nORDER BY order_date DESC\nbind_param s → execute] --> FetchResults

    FetchResults[Fetch all result rows] --> HasRows

    HasRows{Rows\nreturned?}
    HasRows -->|Yes| RenderTable[Render order table\nproduct, qty, total, date, ID]
    HasRows -->|No| RenderEmpty[Render No orders found message]

    RenderTable --> End([Display to Customer])
    RenderEmpty --> End
```
