<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Application Confirmed</title></head>
<body style="font-family:'Inter',Arial,sans-serif;background:#f1f5f9;padding:40px 0">
  <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0">
    <div style="background:linear-gradient(135deg,#4f46e5,#3730a3);padding:32px 36px;text-align:center">
      <div style="font-size:28px;margin-bottom:8px">📋</div>
      <h1 style="color:#fff;font-size:20px;margin:0;font-weight:700">Application Received</h1>
      <p style="color:rgba(255,255,255,0.7);margin:8px 0 0;font-size:14px">Sample Form – Online Assessment</p>
    </div>
    <div style="padding:32px 36px">
      <p style="color:#1e293b;font-size:15px;font-weight:600;margin:0 0 8px">Hi {{ $applicant->name }},</p>
      <p style="color:#64748b;font-size:14px;line-height:1.7;margin:0 0 20px">
        Your application has been successfully submitted. Here are your details:
      </p>
      <table style="width:100%;border-collapse:collapse;font-size:13px">
        <tr><td style="padding:10px 0;color:#64748b;border-bottom:1px solid #f1f5f9;font-weight:500">Name</td><td style="padding:10px 0;color:#1e293b;border-bottom:1px solid #f1f5f9;font-weight:600">{{ $applicant->name }}</td></tr>
        <tr><td style="padding:10px 0;color:#64748b;border-bottom:1px solid #f1f5f9;font-weight:500">Email</td><td style="padding:10px 0;color:#1e293b;border-bottom:1px solid #f1f5f9">{{ $applicant->email }}</td></tr>
        <tr><td style="padding:10px 0;color:#64748b;border-bottom:1px solid #f1f5f9;font-weight:500">Phone</td><td style="padding:10px 0;color:#1e293b;border-bottom:1px solid #f1f5f9">{{ $applicant->phone }}</td></tr>
        <tr><td style="padding:10px 0;color:#64748b;font-weight:500">State</td><td style="padding:10px 0;color:#1e293b">{{ $applicant->state }}, {{ $applicant->district }}</td></tr>
      </table>
      <p style="color:#64748b;font-size:13px;margin-top:24px;line-height:1.7">
        We will review your application and get back to you. Keep this email for your reference.
      </p>
    </div>
    <div style="background:#f8fafc;padding:20px 36px;text-align:center;border-top:1px solid #e2e8f0">
      <p style="color:#94a3b8;font-size:12px;margin:0">© {{ date('Y') }} Sample Form. All rights reserved.</p>
    </div>
  </div>
</body>
</html>
