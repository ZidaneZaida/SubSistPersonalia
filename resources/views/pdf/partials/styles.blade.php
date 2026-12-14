<style>
    @page { margin: 16mm 14mm; }
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 10px;
        line-height: 1.45;
        color: rgb(26, 26, 26);
    }
    .kop-header {
        border-bottom: 3px double rgb(140, 29, 36);
        padding-bottom: 8px;
        margin-bottom: 14px;
    }
    .kop-company {
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: rgb(140, 29, 36);
    }
    .kop-unit {
        font-size: 10px;
        font-weight: bold;
        color: rgb(26, 26, 26);
        margin-top: 2px;
    }
    .kop-contact {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
        font-size: 9px;
        color: rgb(90, 90, 90);
    }
    .kop-contact td {
        padding: 0;
    }
    .kop-phone {
        text-align: right;
    }
    .doc-heading {
        margin-bottom: 12px;
    }
    .doc-heading.center {
        text-align: center;
    }
    .doc-title {
        font-size: 13px;
        font-weight: bold;
        text-transform: uppercase;
        margin: 0;
    }
    .doc-heading.center .doc-title {
        text-decoration: underline;
    }
    .doc-number {
        font-family: DejaVu Sans Mono, monospace;
        font-size: 10.5px;
        font-weight: bold;
        margin-top: 4px;
    }
    .meta-grid {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid rgb(200, 200, 200);
        background-color: rgb(250, 250, 248);
        margin-bottom: 12px;
    }
    .meta-grid td {
        padding: 4px 8px;
        vertical-align: top;
        font-size: 9.5px;
        border-bottom: 1px solid rgb(230, 228, 222);
    }
    .meta-grid td.label {
        width: 18%;
        color: rgb(90, 90, 90);
    }
    .meta-grid td.val {
        width: 32%;
        font-family: DejaVu Sans Mono, monospace;
    }
    .letter-box {
        border: 1px solid rgb(200, 200, 200);
        background-color: rgb(250, 250, 248);
        padding: 12px 14px;
        margin-bottom: 12px;
    }
    table.bio {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0 8px 16px;
    }
    table.bio td {
        padding: 3px 4px;
        vertical-align: top;
    }
    table.bio td.label {
        width: 30%;
        color: rgb(90, 90, 90);
    }
    table.ledger {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    table.ledger th,
    table.ledger td {
        border: 1px solid rgb(185, 185, 185);
        padding: 4px 6px;
        text-align: left;
        vertical-align: top;
        font-size: 9px;
    }
    table.ledger th {
        background-color: rgb(242, 240, 234);
        font-weight: bold;
    }
    table.ledger th.num,
    table.ledger td.num {
        text-align: right;
        font-family: DejaVu Sans Mono, monospace;
    }
    .summary-strip {
        border: 1px solid rgb(200, 200, 200);
        background-color: rgb(250, 250, 248);
        padding: 6px 8px;
        margin-bottom: 12px;
        font-size: 9.5px;
    }
    .sign-grid {
        width: 100%;
        border-collapse: collapse;
        margin-top: 18px;
    }
    .sign-grid td {
        vertical-align: top;
        padding: 4px;
        font-size: 9.5px;
    }
    .sign-space {
        height: 36px;
    }
    .sign-name {
        font-weight: bold;
    }
    .sign-role {
        font-size: 9px;
        color: rgb(90, 90, 90);
    }
    .esign-box {
        display: inline-block;
        border: 1px dashed rgb(140, 29, 36);
        background-color: rgb(252, 249, 248);
        padding: 5px 8px;
        margin: 6px 0;
        text-align: left;
        min-width: 170px;
    }
    .esign-title {
        font-family: DejaVu Sans Mono, monospace;
        font-size: 7.5px;
        font-weight: bold;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        color: rgb(140, 29, 36);
    }
    .esign-signer {
        font-size: 8.5px;
        font-weight: bold;
        color: rgb(26, 26, 26);
        margin-top: 2px;
    }
    .esign-meta {
        font-family: DejaVu Sans Mono, monospace;
        font-size: 7.5px;
        color: rgb(90, 90, 90);
        margin-top: 2px;
    }
    .esign-pending {
        display: inline-block;
        border: 1px dashed rgb(185, 185, 185);
        background-color: rgb(250, 250, 248);
        padding: 7px 10px;
        margin: 6px 0;
        font-size: 8px;
        font-style: italic;
        color: rgb(115, 115, 115);
        min-width: 155px;
        text-align: center;
    }
    .qr-caption {
        font-size: 8.5px;
        color: rgb(90, 90, 90);
        margin-top: 4px;
    }
    .footnote {
        margin-top: 12px;
        border-top: 1px solid rgb(215, 215, 215);
        padding-top: 6px;
        font-size: 8.5px;
        color: rgb(90, 90, 90);
    }
    .mono {
        font-family: DejaVu Sans Mono, monospace;
    }
</style>
