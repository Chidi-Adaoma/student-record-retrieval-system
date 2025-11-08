<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abia Poly | Record Retrieval Service</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="header">
        <div class="logo">🏛️ Abia State Polytechnic</div>
        <h1>Student Records Service Portal</h1>
        <p>Submit a request or track the status of your document retrieval.</p>
    </div>

    <div class="container" >

        <div >
        <div class="card" id="request-card">
            <h2>Submit New Record Request</h2>
            <form id="submissionForm">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required placeholder="John Doe">
                
                <label for="matric_no">Matriculation Number</label>
                <input type="text" id="matric_no" name="matric_no" required placeholder="AP/ND/20/001">
                
                <label for="email">Email Address (For Notification)</label>
                <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required placeholder="080XXXXXXXX">
                
                <label for="purpose">Purpose of Request (Transcript, Attestation, etc.)</label>
                <textarea id="purpose" name="purpose" required rows="3" placeholder="I need my Transcript for NYSC registration."></textarea>
                
                <button type="submit" id="submitRequestBtn">Submit Request</button>
            </form>
            <div id="submissionResponse" class="status-box"></div>
        </div>

        <div class="card" id="tracker-card">
            <h2>&#128269; Track Request Status</h2>
            <form id="trackingForm">
                <label for="request_ref">Enter Request Reference No.</label>
                <input type="text" id="request_ref" name="request_ref" required placeholder="e.g., APX0001">
                <button type="submit" id="submitTrackBtn">Check Status</button>
            </form>
            <div id="trackingResponse" class="status-box"></div>
        </div>

        </div>
        
        <div class="status-key">
            <p><strong>Status Key:</strong></p>
            <span class="key-item pending">PENDING</span>
            <span class="key-item approved">APPROVED</span>
            <span class="key-item ready">READY</span>
            <span class="key-item collected">COLLECTED</span>
            <span class="key-item rejected">REJECTED</span>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>