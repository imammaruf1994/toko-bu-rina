<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>@yield('title', 'Toko Bu Rina')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-light: #ecfdf5;
            --text: #17211f;
            --muted: #75817e;
            --border: #e8eeeb;
            --surface: #ffffff;
            --background: #f8faf9;
            --danger: #dc2626;
            --radius: 14px;
            --shadow: 0 8px 30px rgba(15, 23, 42, .045);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .site-header {
            background: rgba(255, 255, 255, .95);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(12px);
        }

        .navbar {
            max-width: 1180px;
            height: 72px;
            margin: auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            color: #64716d;
            font-weight: 500;
        }

        .nav-links a:hover,
        .text-link:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 38px 24px 64px;
            min-height: calc(100vh - 145px);
        }

        .auth-page {
            max-width: 460px;
            margin: 50px auto;
            padding: 36px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        /* Authentication form refinement */
        .auth-page {
            max-width: 440px;
            padding: 38px;
        }

        .auth-page h1 {
            margin: 0 0 8px;
            color: var(--text);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .auth-page .subtitle {
            margin: 0 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .auth-form .form-group {
            margin-bottom: 17px;
        }

        .auth-form input {
            display: block;
            width: 100%;
            min-height: 48px;
            font-size: 14px;
        }

        .auth-form .btn {
            min-height: 48px;
            margin-top: 5px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-page .link {
            padding-top: 5px;
        }

        .auth-page .link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-page .link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .auth-page {
                max-width: 100%;
                padding: 28px 22px;
            }
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-heading h1 {
            font-size: 26px;
            letter-spacing: -.8px;
            margin: 0 0 8px;
        }

        .auth-heading p {
            color: var(--muted);
            margin: 0;
        }

        .auth-logo {
            width: 54px;
            height: 54px;
            border-radius: 17px;
            margin: 0 auto 20px;
            background: var(--primary-light);
            color: var(--primary);
            display: grid;
            place-items: center;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        input {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: var(--text);
            outline: none;
            transition: .2s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .10);
        }

        input::placeholder {
            color: #aab4b0;
        }

        .btn {
            min-height: 42px;
            padding: 10px 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            transition: .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: white;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-block {
            width: 100%;
        }

        .btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .text-link {
            color: var(--primary);
            font-weight: 600;
        }

        .link {
            text-align: center;
            margin-top: 23px;
            color: var(--muted);
            font-size: 13px;
        }

        .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary-dark);
            border: 1px solid #d1fae5;
            font-size: 13px;
        }

        .error {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 10px;
            background: #fef2f2;
            color: var(--danger);
            font-size: 13px;
        }

        .error ul {
            margin: 0;
            padding-left: 18px;
        }

        .site-footer {
            border-top: 1px solid var(--border);
            background: white;
            padding: 23px 24px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        .icon {
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .icon-sm {
            width: 15px;
            height: 15px;
        }

        .icon-lg {
            width: 24px;
            height: 24px;
        }

        @media (max-width: 640px) {
            .navbar {
                height: 64px;
                padding: 0 17px;
            }

            .nav-links {
                display: none;
            }

            .page-container {
                padding: 25px 17px 45px;
            }

            .auth-page {
                margin: 20px auto;
                padding: 27px 22px;
                border-radius: 16px;
            }

            .brand {
                font-size: 16px;
            }

            .nav-actions {
                gap: 7px;
            }
        }

        /* Product catalog */
        .catalog-hero {
            padding: 34px;
            margin-bottom: 30px;
            border-radius: 20px;
            background: linear-gradient(120deg, #ecfdf5, #f0fdfa);
            border: 1px solid #d9f5e8;
        }

        .catalog-hero h1 {
            margin: 0 0 9px;
            font-size: clamp(25px, 4vw, 34px);
            letter-spacing: -1.2px;
        }

        .catalog-hero p {
            margin: 0;
            color: var(--muted);
            max-width: 520px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: -.5px;
        }

        .product-count {
            color: var(--muted);
            font-size: 12px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            min-width: 0;
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-3px);
            border-color: #b7e8d3;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .07);
        }

        .product-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
            margin-bottom: 18px;
        }

        .product-card h3 {
            margin: 0 0 8px;
            font-size: 16px;
            letter-spacing: -.3px;
        }

        .product-price {
            color: var(--primary-dark);
            font-size: 20px;
            font-weight: 800;
            margin: 5px 0 14px;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 20px;
        }

        .product-card .btn {
            margin-top: auto;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            background: white;
            border: 1px dashed var(--border);
            border-radius: 16px;
            color: var(--muted);
        }

        @media (max-width: 850px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .catalog-hero {
                padding: 25px 21px;
            }

            .product-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .product-card {
                padding: 19px;
            }
        }


        .product-photo-placeholder {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 12px;
            background: #f1f4f2;
            border: 1px solid #e8eeeb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #98a39e;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 19px;
        }

        .product-photo-placeholder span {
            display: flex;
            align-items: center;
            gap: 8px;
        }


        /* Checkout page */
        .checkout-wrapper {
            max-width: 900px;
            margin: 10px auto;
        }

        .checkout-title {
            margin: 0 0 7px;
            font-size: 27px;
            letter-spacing: -.8px;
        }

        .checkout-subtitle {
            margin: 0 0 28px;
            color: var(--muted);
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .checkout-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .checkout-card h2 {
            font-size: 16px;
            margin: 0 0 20px;
        }

        .checkout-product {
            padding: 18px;
            border-radius: 12px;
            background: var(--background);
            border: 1px solid var(--border);
        }

        .checkout-product-name {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .checkout-info {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 0;
            color: var(--muted);
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        .checkout-info strong {
            color: var(--text);
            text-align: right;
        }

        .checkout-price {
            margin-top: 18px;
            color: var(--primary-dark);
            font-size: 24px;
            font-weight: 800;
        }

        .checkout-note {
            margin-top: 16px;
            padding: 12px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 12px;
        }

        .checkout-form input[type="number"] {
            margin-bottom: 18px;
        }

        .checkout-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .checkout-back:hover {
            color: var(--primary);
        }

        @media (max-width: 680px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .checkout-card {
                padding: 21px;
            }

            .checkout-title {
                font-size: 24px;
            }
        }


        /* Order detail */
        .order-detail-wrapper {
            max-width: 1100px;
            margin: 10px auto;
        }

        .order-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 27px;
        }

        .order-eyebrow {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            margin-bottom: 8px;
        }

        .order-detail-header h1 {
            margin: 0;
            font-size: 27px;
            letter-spacing: -.8px;
        }

        .order-detail-header p {
            color: var(--muted);
            margin: 4px 0 0;
            font-size: 13px;
        }

        .order-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-paid {
            color: #047857;
            background: #ecfdf5;
        }

        .status-pending {
            color: #a16207;
            background: #fefce8;
        }

        .status-cancelled {
            color: #b91c1c;
            background: #fef2f2;
        }

        .order-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(260px, .9fr);
            gap: 22px;
            align-items: start;
        }

        .order-main-column,
        .order-side-column {
            display: grid;
            gap: 20px;
        }

        .order-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .order-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .order-heading-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
        }

        .order-card-heading h2,
        .order-card h2 {
            margin: 0;
            font-size: 16px;
        }

        .order-card-heading p {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 0;
            border-bottom: 1px solid var(--border);
        }

        .order-item-placeholder {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #f1f4f2;
            color: #98a39e;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            font-size: 9px;
        }

        .order-item-info {
            flex: 1;
            min-width: 0;
        }

        .order-item-info h3 {
            margin: 0 0 6px;
            font-size: 14px;
        }

        .order-item-info p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .order-item-info p span {
            margin-left: 6px;
        }

        .order-item-subtotal {
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 20px;
            font-size: 13px;
        }

        .order-total-row strong {
            color: var(--primary-dark);
            font-size: 19px;
        }

        .order-summary-card h2 {
            margin-bottom: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .summary-row span {
            color: var(--muted);
        }

        .summary-row strong {
            text-align: right;
        }

        .summary-divider {
            border-top: 1px solid var(--border);
            margin: 19px 0;
        }

        .summary-total {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .summary-total span {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-total strong {
            color: var(--primary-dark);
            font-size: 21px;
        }

        .order-help-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            border-radius: 13px;
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .order-help-card strong {
            font-size: 12px;
        }

        .order-help-card p {
            margin: 4px 0 0;
            font-size: 11px;
            line-height: 1.6;
        }

        .payment-deadline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            padding: 15px;
            border-radius: 11px;
            background: #fffbeb;
            color: #92400e;
        }

        .deadline-label {
            display: block;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .payment-deadline strong {
            font-size: 13px;
        }

        .payment-success-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .payment-success-icon {
            color: #15803d;
        }

        .payment-success-card p {
            margin: 5px 0;
            color: #166534;
            font-size: 12px;
        }

        .payment-reference {
            color: var(--muted);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .order-navigation {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        @media (max-width: 760px) {
            .order-detail-grid {
                grid-template-columns: 1fr;
            }

            .order-detail-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .order-side-column {
                order: -1;
            }
        }

        @media (max-width: 480px) {
            .order-card {
                padding: 18px;
            }

            .order-item {
                gap: 10px;
                flex-wrap: wrap;
            }

            .order-item-placeholder {
                width: 56px;
                height: 56px;
            }

            .order-item-subtotal {
                width: 100%;
                text-align: left;
                padding-left: 66px;
            }

            .order-navigation .btn {
                flex: 1;
            }
        }


        /* Order history */
        .orders-wrapper {
            max-width: 1000px;
            margin: 10px auto;
        }

        .orders-header {
            margin-bottom: 27px;
        }

        .orders-header h1 {
            margin: 0 0 7px;
            font-size: 27px;
            letter-spacing: -.8px;
        }

        .orders-header p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .orders-list {
            display: grid;
            gap: 15px;
        }

        .order-history-card {
            padding: 22px 24px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .history-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--border);
        }

        .history-order-number {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
        }

        .history-order-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .history-order-date {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
            font-weight: 400;
        }

        .history-card-body {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            padding: 19px 0;
        }

        .history-info-label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .history-info-value {
            font-size: 14px;
            font-weight: 700;
        }

        .history-info-value.total {
            color: var(--primary-dark);
            font-size: 17px;
        }

        .history-card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .history-empty {
            text-align: center;
            padding: 55px 20px;
            background: white;
            border: 1px dashed var(--border);
            border-radius: 16px;
        }

        .history-empty-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 16px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .history-empty h2 {
            margin: 0 0 7px;
            font-size: 17px;
        }

        .history-empty p {
            color: var(--muted);
            font-size: 13px;
            margin: 0 0 18px;
        }

        .orders-pagination {
            margin-top: 25px;
        }

        .orders-pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .orders-pagination a,
        .orders-pagination span[aria-current="page"] {
            display: inline-block;
            padding: 7px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .order-history-card {
                padding: 17px;
            }

            .history-card-top {
                align-items: flex-start;
            }

            .history-card-body {
                grid-template-columns: 1fr 1fr;
                gap: 17px 12px;
            }

            .history-card-actions {
                flex-direction: column;
            }

            .history-card-actions .btn {
                width: 100%;
            }
        }


        /* Catalog pagination */
        .catalog-pagination {
            margin-top: 32px;
            display: flex;
            justify-content: center;
        }

        .catalog-pagination nav {
            display: flex;
            justify-content: center;
        }

        .catalog-pagination nav>div:first-child {
            display: none;
        }

        .catalog-pagination nav>div:last-child {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .catalog-pagination a,
        .catalog-pagination span[aria-current="page"],
        .catalog-pagination span[aria-disabled="true"] {
            min-width: 38px;
            height: 38px;
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--text);
            font-size: 12px;
        }

        .catalog-pagination span[aria-current="page"] {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .catalog-pagination a:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .catalog-pagination span[aria-disabled="true"] {
            color: #b8c1bd;
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="site-header">
        <nav class="navbar">
            <a href="{{ route('products.index') }}" class="brand">
                <span class="brand-icon">
                    <i data-lucide="shopping-bag" class="icon"></i>
                </span>
                <span>Toko Bu Rina</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('products.index') }}">Beranda</a>

                @auth
                <a href="{{ route('orders.index') }}">Pesanan Saya</a>
                @endauth
            </div>

            <div class="nav-actions">
                @auth
                <span style="color:var(--muted);font-size:12px;">
                    Halo, {{ auth()->user()->name }}
                </span>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar
                </a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="page-container">
        @if (request()->routeIs('login', 'register'))
        <section class="auth-page">
            @yield('content')
        </section>
        @else
        @yield('content')
        @endif
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} Toko Bu Rina. Dibuat dengan sepenuh hati.
    </footer>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>

    @stack('scripts')

</body>

</html>