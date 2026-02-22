<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Tenant Created</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: bold;">
                                🆕 New Tenant Created
                            </h1>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 20px 0; color: #666666; font-size: 16px; line-height: 1.6;">
                                A new tenant business has been successfully created and set up on Fixitize.
                            </p>
                            
                            <!-- Tenant Details Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8f9fa; border-radius: 6px; margin: 30px 0;">
                                <tr>
                                    <td style="padding: 25px;">
                                        <h3 style="margin: 0 0 15px 0; color: #333333; font-size: 18px; font-weight: bold;">
                                            Tenant Information
                                        </h3>
                                        
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; width: 35%;">
                                                    <strong>Business Name:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px;">
                                                    {{ $businessName }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; padding-top: 8px;">
                                                    <strong>Owner Name:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px; padding-top: 8px;">
                                                    {{ $fullName }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; padding-top: 8px;">
                                                    <strong>Email:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px; padding-top: 8px;">
                                                    {{ $email }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; padding-top: 8px;">
                                                    <strong>Domain:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px; padding-top: 8px;">
                                                    <a href="{{ $tenantUrl }}" style="color: #667eea; text-decoration: none;">
                                                        {{ $domain }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; padding-top: 8px;">
                                                    <strong>Tenant ID:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px; padding-top: 8px; font-family: monospace;">
                                                    {{ $tenant->id }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666666; font-size: 14px; padding-top: 8px;">
                                                    <strong>Created At:</strong>
                                                </td>
                                                <td style="color: #333333; font-size: 14px; padding-top: 8px;">
                                                    {{ $createdAt }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Status Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #d4edda; border-left: 4px solid #28a745; border-radius: 4px; margin: 20px 0;">
                                <tr>
                                    <td style="padding: 15px 20px;">
                                        <p style="margin: 0; color: #155724; font-size: 14px;">
                                            ✅ <strong>Status:</strong> Database created, migrated, and fully seeded. Customer notified via email.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin: 20px 0 0 0; color: #666666; font-size: 14px; line-height: 1.6;">
                                The tenant account is fully operational and the customer has been sent their login credentials.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 30px; text-align: center; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 10px 0; color: #999999; font-size: 12px;">
                                This is an automated notification from Fixitize
                            </p>
                            <p style="margin: 0; color: #999999; font-size: 12px;">
                                © {{ date('Y') }} Fixitize. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

