<style>
    @page {
        size: A4;
        margin-left: 20px;
        margin-right: 20px;
        margin-top: 100px;
        margin-bottom: 60px;
        font-size: 12px;
    }

    body {
        font-family: Arial, sans-serif;
        margin: 0px;
        padding: 0px;
        background: #fff;
        color: #000;
    }

    .print-header {
        position: fixed;
        top: -90px;
        left: 0px;
        right: 0px;
        text-align: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
    }

    .print-header .company-logo {
        max-width: 80px;
        height: auto;
        margin-bottom: 5px;
    }

    .print-header .company-info {
        margin-top: 5px;
    }

    .print-header .company-details {
        font-size: 10px;
        font-weight: bold;
        margin: 0;
        padding: 0;
        line-height: 1.4;
    }

    .print-header .company-details span {
        display: inline-block;
    }

    .content-wrapper {
        margin-top: 20px;
        padding-top: 10px;
    }

    .report-title {
        text-align: center;
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 15px;
        margin-top: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    th,
    td {
        border: 1px solid #444;
        padding: 5px;
        text-align: left;
        font-size: 11px;
    }

    th {
        background-color: #eee;
        font-weight: bold;
    }

    @media print {
        body {
            margin: 0;
            padding: 0;
        }

        .no-print {
            display: none;
        }

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    }

    .center {
        text-align: center;
    }

    .bold {
        font-weight: bold;
    }

    .print-footer {
        position: fixed;
        bottom: -50px;
        left: 0px;
        right: 0px;
        height: 30px;
        text-align: center;
        font-size: 11px;
        color: #777;
    }
</style>
