<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:30px 10px;">

            <!-- Main Container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                    <td style="background:#2563eb;padding:20px;color:#ffffff;">
                        <table width="100%">
                            <tr>
                                <td>
                                    <h2 style="margin:0;">{{$mail['name']}}</h2>
                                    <p style="margin:5px 0 0;font-size:13px;">Invoice Details</p>
                                </td>
                                <td align="right">
                                    <h3 style="margin:0;">INVOICE</h3>
                                    <p style="margin:5px 0 0;font-size:13px;">#INV-1024</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Client Info -->
                <tr>
                    <td style="padding:20px;">
                        <table width="100%">
                            <tr>
                                <td>
                                    <strong>Billed To:</strong><br>
                                    John Doe<br>
                                    john@example.com<br>
                                    +91 9876543210
                                </td>
                                <td align="right">
                                    <strong>Invoice Date:</strong><br>
                                    02 Feb 2026<br><br>
                                    <strong>Status:</strong><br>
                                    <span style="color:#16a34a;font-weight:bold;">PAID</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Table -->
                <tr>
                    <td style="padding:0 20px;">
                        <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
                            <tr style="background:#f1f5f9;">
                                <th align="left" style="border:1px solid #e5e7eb;">Item</th>
                                <th align="center" style="border:1px solid #e5e7eb;">Qty</th>
                                <th align="right" style="border:1px solid #e5e7eb;">Price</th>
                                <th align="right" style="border:1px solid #e5e7eb;">Total</th>
                            </tr>
                            <tr>
                                <td style="border:1px solid #e5e7eb;">Web Development Service</td>
                                <td align="center" style="border:1px solid #e5e7eb;">1</td>
                                <td align="right" style="border:1px solid #e5e7eb;">₹10,000</td>
                                <td align="right" style="border:1px solid #e5e7eb;">₹10,000</td>
                            </tr>
                            <tr>
                                <td colspan="3" align="right" style="border:1px solid #e5e7eb;"><strong>Subtotal</strong></td>
                                <td align="right" style="border:1px solid #e5e7eb;">₹10,000</td>
                            </tr>
                            <tr>
                                <td colspan="3" align="right" style="border:1px solid #e5e7eb;"><strong>GST (18%)</strong></td>
                                <td align="right" style="border:1px solid #e5e7eb;">₹1,800</td>
                            </tr>
                            <tr style="background:#f8fafc;">
                                <td colspan="3" align="right" style="border:1px solid #e5e7eb;"><strong>Grand Total</strong></td>
                                <td align="right" style="border:1px solid #e5e7eb;"><strong>{{$mail['amount']}}</strong></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Button -->
                <tr>
                    <td align="center" style="padding:25px;">
                        <a href="#" style="background:#2563eb;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:bold;">
                            Download Invoice (PDF)
                        </a>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f8fafc;padding:15px;text-align:center;font-size:12px;color:#6b7280;">
                        © 2026 Techsima Solution Pvt. Ltd.<br>
                        This is an auto-generated invoice email.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
