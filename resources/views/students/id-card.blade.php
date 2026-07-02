<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student ID Card</title>
    <style>
        @page { 
            size: 3.5in 2.2in; 
            margin: 0; 
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }
        .card { 
            width: 3.35in; 
            height: 2.1in; 
            background: #fff;
            border: 2px solid #1a3a5c;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        .card-header { 
            background: linear-gradient(135deg, #1a3a5c, #2d6aa0);
            color: white;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .school-logo {
            width: 30px;
            height: 30px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #1a3a5c;
            font-size: 14px;
            flex-shrink: 0;
        }
        .header-text h3 {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .header-text p {
            font-size: 7px;
            opacity: 0.9;
            letter-spacing: 1px;
        }
        .card-body {
            padding: 10px 12px;
            display: flex;
            gap: 10px;
        }
        .photo-section {
            flex-shrink: 0;
            text-align: center;
        }
        .photo {
            width: 65px;
            height: 80px;
            border: 2px solid #1a3a5c;
            border-radius: 5px;
            overflow: hidden;
            background: #e5e7eb;
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .no-photo {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #999;
        }
        .photo-section .signature {
            font-size: 6px;
            color: #666;
            margin-top: 3px;
        }
        .info-section {
            flex: 1;
            font-size: 7.5px;
            line-height: 1.6;
        }
        .info-section .student-name {
            font-size: 10px;
            font-weight: bold;
            color: #1a3a5c;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dotted #ddd;
            padding: 1.5px 0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            width: 40%;
        }
        .info-value {
            color: #333;
            width: 60%;
        }
        .card-footer {
            background: #f0f4f8;
            padding: 6px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 6px;
            color: #666;
            border-top: 1px solid #ddd;
        }
        .barcode {
            font-family: 'Courier New', monospace;
            font-size: 7px;
            letter-spacing: 1px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            color: rgba(26, 58, 92, 0.03);
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="watermark">SMS</div>
        
        <div class="card-header">
            <div class="school-logo">SMS</div>
            <div class="header-text">
                <h3>Student Management System</h3>
                <p>STUDENT IDENTITY CARD</p>
            </div>
        </div>
        
        <div class="card-body">
            <div class="photo-section">
                <div class="photo">
                    @if($student->photo)
                        <img src="{{ public_path('storage/'.$student->photo) }}" alt="Photo">
                    @else
                        <div class="no-photo">Photo</div>
                    @endif
                </div>
                <div class="signature">Authorized Sign</div>
            </div>
            
            <div class="info-section">
                <div class="student-name">{{ $student->full_name }}</div>
                <div class="info-row">
                    <span class="info-label">Roll No:</span>
                    <span class="info-value">{{ $student->roll_no }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Class:</span>
                    <span class="info-value">{{ $student->class->class_name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">DOB:</span>
                    <span class="info-value">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span class="info-value">{{ ucfirst($student->gender ?? 'N/A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $student->phone ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">{{ \Illuminate\Support\Str::limit($student->address, 25) ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        
        <div class="card-footer">
            <span>Valid: {{ date('Y') }}-{{ date('Y')+1 }}</span>
            <span class="barcode">||{{ $student->roll_no }}||</span>
            <span>ID: SMS-{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>
</body>
</html>