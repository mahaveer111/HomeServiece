<?php
require 'config.php';
if (isset($_SESSION['provider_id'])) {
    header("Location: index.php");
    exit;
}
$cats = $conn->query("SELECT * FROM categories ORDER BY cat_group, cat_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Login & Apply - HomeService</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div><b>HomeService</b> — Provider / Worker Portal</div>
    <div><a href="index.php">Dashboard</a></div>
</div>

<div class="auth-box">
    <div id="loginBox">
        <h2 style="margin-top:0; text-align:center;">Provider Login</h2>
        <form onsubmit="authAjax(event, 'prov_login')">
            <label>Registered Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
            <button type="submit">Login</button>
        </form>
        <div class="toggle-link">
            Want to work with us? <span onclick="toggleForm('register')">Apply & Register</span>
        </div>
        <div class="toggle-link" style="margin-top:10px; border-top:1px solid #e5e7eb; padding-top:10px;">
            Looking for a service? <a href="../customer/login.php" style="color:#2563eb; font-weight:bold;">Go to Customer Portal</a>
        </div>
    </div>

    <div id="registerBox" style="display:none;">
        <h2 style="margin-top:0; text-align:center;">Apply as Service Provider</h2>
        <form id="provRegForm" onsubmit="authAjax(event, 'prov_register')" enctype="multipart/form-data">
            
            <!-- STEP 1: BASIC DETAILS + ID PROOF DROPDOWN + OTP -->
            <div style="background:#f8fafc; padding:12px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom:12px;">
                <b style="color:#1d4ed8; font-size:13px;">Step 1: Identity & OTP Verification</b>

                <label>Full Name</label>
                <input type="text" name="full_name" id="regName" placeholder="Full Name" required>

                <label>Gender</label>
                <select name="gender" id="regGender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>

                <label>Birthdate (DOB)</label>
                <input type="date" name="dob" id="regDob" max="<?= date('Y-m-d', strtotime('-18 years')) ?>" required>

                <label>Email Address (Unique)</label>
                <input type="email" name="email" id="regEmail" placeholder="Email address" required>

                <label>Mobile Number (10 Digits)</label>
                <input type="tel" name="mobile" id="regMobile" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile" required>

                <label>Select ID Proof Type</label>
                <select name="id_type" id="idTypeSelect" onchange="updateIdRule()" required>
                    <option value="">-- Select ID Proof --</option>
                    <option value="Aadhaar Card">Aadhaar Card (12 Digits)</option>
                    <option value="PAN Card">PAN Card (10 Characters)</option>
                    <option value="Voter ID">Voter ID / EPIC (10 Characters)</option>
                    <option value="Driving License">Driving License (15-16 Characters)</option>
                    <option value="Passport">Passport (8 Characters)</option>
                </select>

                <label id="idNumLabel">ID Proof Number</label>
                <input type="text" name="id_number" id="idNumInput" placeholder="Select ID Proof type first" style="text-transform:uppercase;" required>
                <small id="idHint" style="color:#6b7280; display:block; margin-top:-6px; margin-bottom:8px;"></small>

                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <button type="button" id="sendOtpBtn" class="btn-green" onclick="generateOtp()" style="width:auto;">Send Verification OTP</button>
                    <span id="regOtpTimer" style="font-size:12px; color:#2563eb; font-weight:600;"></span>
                </div>

                <div id="otpVerifyArea" style="display:none; margin-top:10px; padding-top:10px; border-top:1px dashed #9ca3af;">
                    <div id="otpBanner" style="background:#eff6ff; color:#1e40af; padding:8px; border-radius:6px; font-size:13px; font-weight:bold; margin-bottom:8px;"></div>
                    <label>Enter 6-Digit OTP</label>
                    <div style="display:flex; gap:8px;">
                        <input type="text" name="signup_otp" id="enteredOtpInput" pattern="[0-9]{6}" maxlength="6" placeholder="6-digit OTP" style="margin:0;" required>
                        <button type="button" class="btn-sm" onclick="verifyOtpStep()">Verify OTP</button>
                    </div>
                </div>
            </div>

            <!-- STEP 2: UNLOCKS ONLY AFTER OTP VERIFICATION -->
            <div id="step2Fields" style="display:none;">
                <div style="background:#dcfce7; color:#166534; padding:8px 12px; border-radius:6px; font-size:13px; font-weight:bold; margin-bottom:10px;">
                    OTP Verified! Now complete Step 2 to finish registration.
                </div>

                <label>Qualification</label>
                <select name="qualification" required>
                    <option value="">-- Select Qualification --</option>
                    <option>Below 10th / Experienced</option>
                    <option>10th Pass</option>
                    <option>12th Pass</option>
                    <option>ITI / Technical</option>
                    <option>Diploma</option>
                    <option>Graduate</option>
                    <option>Post Graduate</option>
                </select>

                <label>Work Category</label>
                <select name="cat_id" required>
                    <option value="">-- Select Work Field --</option>
                    <?php while ($c = $cats->fetch_assoc()): ?>
                        <option value="<?= $c['cat_id'] ?>">[<?= $c['cat_group'] ?>] - <?= $c['cat_name'] ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Experience</label>
                <input type="text" name="experience" placeholder="e.g. Fresher / 2 Years / 5 Years" required>

                <label>Base Visit Charge (INR)</label>
                <input type="number" name="visit_charge" min="50" step="10" placeholder="e.g. 199" required>

                <label>State / UT (All India)</label>
                <select name="state" id="regState" required></select>

                <label>City or Rural Area (All Areas)</label>
                <select name="city" id="regArea" required></select>

                <label>Create Password</label>
                <input type="password" name="password" placeholder="Create password" required>

                <label>Upload Selected ID Proof Document (PDF / Image)</label>
                <input type="file" name="kyc_doc" accept="image/*,.pdf" required>

                <label>Live Profile Photo</label>
                <input type="file" name="profile_photo" accept="image/*" capture="user" onchange="previewImg(event)" required>
                <img id="photoPreview" style="display:none; width:72px; height:72px; border-radius:50%; object-fit:cover; margin-bottom:10px; border:2px solid #16a34a;">

                <button type="submit" class="btn-green">Submit Final Application</button>
            </div>
        </form>

        <div class="toggle-link">
            Already registered? <span onclick="toggleForm('login')">Login Here</span>
        </div>
        <div class="toggle-link" style="margin-top:10px; border-top:1px solid #e5e7eb; padding-top:10px;">
            Looking for a service? <a href="../customer/login.php" style="color:#2563eb; font-weight:bold;">Go to Customer Portal</a>
        </div>
    </div>
</div>

<script src="location.js?v=<?= time() ?>"></script>
<script>
const ALL_INDIA_LOCATIONS = {
    "Andhra Pradesh": {
        cities: ["Visakhapatnam", "Vijayawada", "Guntur", "Nellore", "Kurnool", "Tirupati", "Rajahmundry", "Kakinada", "Kadapa", "Anantapur"],
        rural: ["Anakapalle (Rural)", "Tenali (Rural)", "Machilipatnam (Rural)", "Nandyal (Rural)", "Hindupur (Rural)", "Chittoor (Rural)"]
    },
    "Arunachal Pradesh": {
        cities: ["Itanagar", "Naharlagun", "Tawang", "Pasighat", "Ziro", "Bomdila", "Tezu"],
        rural: ["Dirang (Rural)", "Roing (Rural)", "Namsai (Rural)", "Along (Rural)", "Khonsa (Rural)"]
    },
    "Assam": {
        cities: ["Guwahati", "Silchar", "Dibrugarh", "Jorhat", "Nagaon", "Tinsukia", "Tezpur", "Bongaigaon"],
        rural: ["Barpeta (Rural)", "Goalpara (Rural)", "Golaghat (Rural)", "Sibsagar (Rural)", "Karimganj (Rural)", "Nalbari (Rural)"]
    },
    "Bihar": {
        cities: ["Patna", "Gaya", "Bhagalpur", "Muzaffarpur", "Purnia", "Darbhanga", "Bihar Sharif", "Arrah", "Begusarai"],
        rural: ["Danapur (Rural)", "Bodh Gaya (Rural)", "Hajipur (Rural)", "Sasaram (Rural)", "Chapra (Rural)", "Motihari (Rural)", "Samastipur (Rural)"]
    },
    "Chhattisgarh": {
        cities: ["Raipur", "Bhilai", "Bilaspur", "Korba", "Durg", "Raigarh", "Rajnandgaon", "Jagdalpur"],
        rural: ["Dhamtari (Rural)", "Mahasamund (Rural)", "Ambikapur (Rural)", "Kanker (Rural)", "Janjgir (Rural)"]
    },
    "Goa": {
        cities: ["Panaji", "Margao", "Vasco da Gama", "Mapusa", "Ponda", "Bicholim"],
        rural: ["Pernem (Rural)", "Quepem (Rural)", "Canacona (Rural)", "Sanguem (Rural)"]
    },
    "Gujarat": {
        cities: ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Gandhinagar", "Bhavnagar", "Jamnagar", "Junagadh", "Anand", "Nadiad", "Bharuch", "Vapi", "Navsari", "Mehsana", "Palanpur", "Morbi", "Surendranagar", "Bhuj", "Gandhidham", "Patan", "Godhra", "Dahod"],
        rural: ["Dholka (Rural)", "Sanand (Rural)", "Bavla (Rural)", "Viramgam (Rural)", "Dhandhuka (Rural)", "Kalol (Rural)", "Dehgam (Rural)", "Mansa (Rural)", "Umreth (Rural)", "Khambhat (Rural)", "Dabhoi (Rural)", "Savli (Rural)", "Padra (Rural)", "Halol (Rural)", "Unjha (Rural)", "Visnagar (Rural)", "Kadi (Rural)", "Deesa (Rural)", "Gondal (Rural)", "Jetpur (Rural)", "Wankaner (Rural)", "Mahua (Rural)", "Botad (Rural)", "Veraval (Rural)", "Bardoli (Rural)", "Kamrej (Rural)", "Olpad (Rural)"]
    },
    "Haryana": {
        cities: ["Gurugram", "Faridabad", "Panipat", "Ambala", "Yamunanagar", "Rohtak", "Hisar", "Karnal", "Sonipat", "Panchkula"],
        rural: ["Jind (Rural)", "Sirsa (Rural)", "Bhiwani (Rural)", "Rewari (Rural)", "Narnaul (Rural)", "Palwal (Rural)"]
    },
    "Himachal Pradesh": {
        cities: ["Shimla", "Dharamshala", "Mandi", "Solan", "Kullu", "Manali", "Baddi", "Una", "Hamirpur"],
        rural: ["Palampur (Rural)", "Paonta Sahib (Rural)", "Nahan (Rural)", "Chamba (Rural)", "Keylong (Rural)"]
    },
    "Jharkhand": {
        cities: ["Ranchi", "Jamshedpur", "Dhanbad", "Bokaro", "Hazaribagh", "Deoghar", "Giridih", "Ramgarh"],
        rural: ["Chaibasa (Rural)", "Dumka (Rural)", "Medininagar (Rural)", "Ghatsila (Rural)", "Jhumri Telaiya (Rural)"]
    },
    "Karnataka": {
        cities: ["Bengaluru", "Mysuru", "Hubballi-Dharwad", "Mangaluru", "Belagavi", "Kalaburagi", "Ballari", "Shivamogga", "Tumakuru", "Davangere", "Udupi"],
        rural: ["Mandya (Rural)", "Hassan (Rural)", "Chikkamagaluru (Rural)", "Kolar (Rural)", "Bidar (Rural)", "Gokak (Rural)"]
    },
    "Kerala": {
        cities: ["Thiruvananthapuram", "Kochi", "Kozhikode", "Thrissur", "Kannur", "Kollam", "Alappuzha", "Palakkad", "Malappuram"],
        rural: ["Munnar (Rural)", "Varkala (Rural)", "Kottayam (Rural)", "Thalassery (Rural)", "Idukki (Rural)", "Wayanad (Rural)"]
    },
    "Madhya Pradesh": {
        cities: ["Indore", "Bhopal", "Jabalpur", "Gwalior", "Ujjain", "Sagar", "Rewa", "Ratlam", "Satna", "Dewas"],
        rural: ["Mhow (Rural)", "Nagda (Rural)", "Sehore (Rural)", "Itarsi (Rural)", "Khargone (Rural)", "Dhar (Rural)", "Vidisha (Rural)", "Chhindwara (Rural)"]
    },
    "Maharashtra": {
        cities: ["Mumbai", "Pune", "Nagpur", "Nashik", "Thane", "Aurangabad", "Solapur", "Kolhapur", "Amravati", "Navi Mumbai", "Akola", "Jalgaon", "Latur", "Satara"],
        rural: ["Baramati (Rural)", "Lonavala (Rural)", "Shirur (Rural)", "Panvel (Rural)", "Alibaug (Rural)", "Ratnagiri (Rural)", "Karad (Rural)", "Shirdi (Rural)", "Sangamner (Rural)"]
    },
    "Manipur": {
        cities: ["Imphal", "Thoubal", "Bishnupur", "Churachandpur", "Ukhrul"],
        rural: ["Kakching (Rural)", "Senapati (Rural)", "Tamenglong (Rural)", "Moirang (Rural)"]
    },
    "Meghalaya": {
        cities: ["Shillong", "Tura", "Jowai", "Nongstoin", "Baghmara"],
        rural: ["Cherrapunji (Rural)", "Williamnagar (Rural)", "Resubelpara (Rural)", "Mairang (Rural)"]
    },
    "Mizoram": {
        cities: ["Aizawl", "Lunglei", "Champhai", "Serchhip", "Kolasib"],
        rural: ["Lawngtlai (Rural)", "Siaha (Rural)", "Mamit (Rural)", "Khawzawl (Rural)"]
    },
    "Nagaland": {
        cities: ["Kohima", "Dimapur", "Mokokchung", "Tuensang", "Wokha", "Zunheboto"],
        rural: ["Mon (Rural)", "Phek (Rural)", "Peren (Rural)", "Longleng (Rural)"]
    },
    "Odisha": {
        cities: ["Bhubaneswar", "Cuttack", "Rourkela", "Berhampur", "Sambalpur", "Puri", "Balasore", "Bhadrak"],
        rural: ["Jajpur (Rural)", "Kendrapara (Rural)", "Angul (Rural)", "Koraput (Rural)", "Baripada (Rural)"]
    },
    "Punjab": {
        cities: ["Ludhiana", "Amritsar", "Jalandhar", "Patiala", "Bathinda", "Mohali", "Pathankot", "Hoshiarpur", "Moga"],
        rural: ["Khanna (Rural)", "Abohar (Rural)", "Firozpur (Rural)", "Gurdaspur (Rural)", "Barnala (Rural)", "Sangrur (Rural)"]
    },
    "Rajasthan": {
        cities: ["Jaipur", "Jodhpur", "Udaipur", "Kota", "Ajmer", "Bikaner", "Alwar", "Sikar", "Bhilwara", "Sri Ganganagar", "Bharatpur", "Pali"],
        rural: ["Amer (Rural)", "Chomu (Rural)", "Mount Abu (Rural)", "Nathdwara (Rural)", "Jaisalmer (Rural)", "Barmer (Rural)", "Nagaur (Rural)", "Jhunjhunu (Rural)", "Chittorgarh (Rural)"]
    },
    "Sikkim": {
        cities: ["Gangtok", "Namchi", "Gyalshing", "Mangan", "Rongpo"],
        rural: ["Pelling (Rural)", "Ravangla (Rural)", "Jorethang (Rural)", "Soreng (Rural)"]
    },
    "Tamil Nadu": {
        cities: ["Chennai", "Coimbatore", "Madurai", "Tiruchirappalli", "Salem", "Tirunelveli", "Tiruppur", "Erode", "Vellore", "Thoothukudi"],
        rural: ["Pollachi (Rural)", "Kumbakonam (Rural)", "Dindigul (Rural)", "Thanjavur (Rural)", "Nagercoil (Rural)", "Hosur (Rural)"]
    },
    "Telangana": {
        cities: ["Hyderabad", "Warangal", "Nizamabad", "Karimnagar", "Khammam", "Ramagundam", "Mahbubnagar", "Nalgonda"],
        rural: ["Siddipet (Rural)", "Mancherial (Rural)", "Adilabad (Rural)", "Suryapet (Rural)", "Vikarabad (Rural)"]
    },
    "Tripura": {
        cities: ["Agartala", "Udaipur", "Dharmanagar", "Kailasahar", "Belonia"],
        rural: ["Ambassa (Rural)", "Khowai (Rural)", "Teliamura (Rural)", "Santirbazar (Rural)"]
    },
    "Uttar Pradesh": {
        cities: ["Lucknow", "Kanpur", "Ghaziabad", "Agra", "Varanasi", "Meerut", "Prayagraj", "Bareilly", "Noida", "Gorakhpur", "Aligarh", "Moradabad", "Jhansi", "Saharanpur"],
        rural: ["Barabanki (Rural)", "Unnao (Rural)", "Rae Bareli (Rural)", "Jaunpur (Rural)", "Azamgarh (Rural)", "Mathura (Rural)", "Ayodhya (Rural)", "Basti (Rural)", "Sultanpur (Rural)"]
    },
    "Uttarakhand": {
        cities: ["Dehradun", "Haridwar", "Haldwani", "Roorkee", "Rudrapur", "Kashipur", "Rishikesh", "Nainital"],
        rural: ["Mussoorie (Rural)", "Almora (Rural)", "Pauri (Rural)", "Pithoragarh (Rural)", "Tehri (Rural)"]
    },
    "West Bengal": {
        cities: ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri", "Bardhaman", "Malda", "Kharagpur", "Haldia"],
        rural: ["Bolpur (Rural)", "Baharampur (Rural)", "Krishnanagar (Rural)", "Purulia (Rural)", "Bankura (Rural)", "Jalpaiguri (Rural)"]
    },
    "Andaman and Nicobar Islands": {
        cities: ["Sri Vijaya Puram (Port Blair)", "Diglipur", "Rangat", "Mayabunder"],
        rural: ["Havelock / Swaraj Dweep (Rural)", "Neil / Shaheed Dweep (Rural)", "Car Nicobar (Rural)"]
    },
    "Chandigarh": {
        cities: ["Chandigarh"],
        rural: ["Mani Majra (Rural)", "Daria (Rural)", "Behlana (Rural)", "Kaimbwala (Rural)"]
    },
    "Dadra and Nagar Haveli and Daman and Diu": {
        cities: ["Daman", "Diu", "Silvassa"],
        rural: ["Khanvel (Rural)", "Naroli (Rural)", "Varkund (Rural)", "Nani Daman (Rural)"]
    },
    "Delhi": {
        cities: ["New Delhi", "North Delhi", "South Delhi", "East Delhi", "West Delhi", "Dwarka", "Rohini", "Saket", "Karol Bagh", "Janakpuri"],
        rural: ["Najafgarh (Rural)", "Narela (Rural)", "Alipur (Rural)", "Mehrauli (Rural)", "Bawana (Rural)"]
    },
    "Jammu and Kashmir": {
        cities: ["Srinagar", "Jammu", "Anantnag", "Baramulla", "Sopore", "Kathua", "Udhampur"],
        rural: ["Pahalgam (Rural)", "Gulmarg (Rural)", "Kupwara (Rural)", "Pulwama (Rural)", "Rajouri (Rural)"]
    },
    "Ladakh": {
        cities: ["Leh", "Kargil"],
        rural: ["Nubra (Rural)", "Diskit (Rural)", "Zanskar (Rural)", "Drass (Rural)"]
    },
    "Lakshadweep": {
        cities: ["Kavaratti", "Agatti", "Minicoy", "Amini"],
        rural: ["Andrott (Rural)", "Kadmat (Rural)", "Kalpeni (Rural)"]
    },
    "Puducherry": {
        cities: ["Puducherry", "Karaikal", "Mahe", "Yanam"],
        rural: ["Villianur (Rural)", "Bahour (Rural)", "Ariyankuppam (Rural)"]
    }
};

function setupAllIndiaDropdowns(stateId, areaId, defState = "") {
    const sEl = document.getElementById(stateId);
    const aEl = document.getElementById(areaId);
    if (!sEl || !aEl) return;

    const states = Object.keys(ALL_INDIA_LOCATIONS).sort();
    sEl.innerHTML = `<option value="">-- Select State / UT (${states.length}) --</option>` +
        states.map(st => `<option value="${st}" ${st === defState ? 'selected' : ''}>${st}</option>`).join('');

    function renderAreas(stVal) {
        if (!stVal || !ALL_INDIA_LOCATIONS[stVal]) {
            aEl.innerHTML = `<option value="">-- Select State First --</option>`;
            return;
        }
        const d = ALL_INDIA_LOCATIONS[stVal];
        aEl.innerHTML =
            `<option value="">-- Select City or Rural Area --</option>` +
            `<optgroup label="Major Cities (${d.cities.length})">` +
            d.cities.map(c => `<option value="${c}">${c}</option>`).join('') +
            `</optgroup>` +
            `<optgroup label="Rural Areas / Talukas (${d.rural.length})">` +
            d.rural.map(r => `<option value="${r}">${r}</option>`).join('') +
            `</optgroup>`;
    }

    sEl.onchange = () => renderAreas(sEl.value);
    renderAreas(defState);
}
setupAllIndiaDropdowns('regState', 'regArea');

let regOtpTimerId = null;
function startRegOtpTimer(seconds = 30) {
    const btn = document.getElementById('sendOtpBtn');
    const lbl = document.getElementById('regOtpTimer');
    if (!btn) return;
    if (regOtpTimerId) clearInterval(regOtpTimerId);

    let left = seconds;
    btn.disabled = true;
    btn.textContent = `Resend in ${left}s`;
    if (lbl) lbl.textContent = `Resend OTP in ${left}s`;

    regOtpTimerId = setInterval(() => {
        left--;
        if (left > 0) {
            btn.textContent = `Resend in ${left}s`;
            if (lbl) lbl.textContent = `Resend OTP in ${left}s`;
        } else {
            clearInterval(regOtpTimerId);
            btn.disabled = false;
            btn.textContent = '🔄 Resend New OTP';
            if (lbl) lbl.textContent = 'Ready to resend new OTP';
        }
    }, 1000);
}

const idRules = {
    "Aadhaar Card": { pattern: "^[0-9]{12}$", max: 12, placeholder: "Enter 12-digit ID Number", hint: "Must be 12 numeric digits." },
    "PAN Card": { pattern: "^[A-Za-z]{5}[0-9]{4}[A-Za-z]{1}$", max: 10, placeholder: "e.g. ABCDE1234F", hint: "Must be 10 characters: 5 letters, 4 digits, 1 letter." },
    "Voter ID": { pattern: "^[A-Za-z]{3}[0-9]{7}$", max: 10, placeholder: "e.g. ABC1234567", hint: "Must be 10 characters: 3 letters followed by 7 digits." },
    "Driving License": { pattern: "^[A-Za-z]{2}[0-9]{2}[A-Za-z0-9]{11,12}$", max: 16, placeholder: "e.g. GJ0120220012345", hint: "Must be 15 to 16 alphanumeric characters." },
    "Passport": { pattern: "^[A-Za-z]{1}[0-9]{7}$", max: 8, placeholder: "e.g. A1234567", hint: "Must be 8 characters: 1 letter followed by 7 digits." }
};

function updateIdRule() {
    const type = document.getElementById('idTypeSelect').value;
    const inp = document.getElementById('idNumInput');
    const hint = document.getElementById('idHint');
    inp.value = "";
    if (idRules[type]) {
        inp.pattern = idRules[type].pattern;
        inp.maxLength = idRules[type].max;
        inp.placeholder = idRules[type].placeholder;
        hint.innerText = idRules[type].hint;
    } else {
        inp.removeAttribute('pattern');
        inp.placeholder = "Select ID Proof type first";
        hint.innerText = "";
    }
}

async function generateOtp() {
    const name = document.getElementById('regName').value.trim();
    const gender = document.getElementById('regGender').value;
    const dob = document.getElementById('regDob').value;
    const email = document.getElementById('regEmail').value.trim();
    const mobile = document.getElementById('regMobile').value.trim();
    const idType = document.getElementById('idTypeSelect').value;
    const idNum = document.getElementById('idNumInput').value.trim().toUpperCase();

    if (!name || !gender || !dob || !email || !mobile || !idType || !idNum) {
        alert("Please fill Name, Gender, DOB, Email, Mobile, ID Proof Type, and ID Number first.");
        return;
    }

    const rule = idRules[idType];
    if (!rule || !(new RegExp(rule.pattern)).test(idNum)) {
        alert("Invalid " + idType + " format! " + (rule ? rule.hint : ""));
        return;
    }

    let fd = new FormData();
    fd.append('action', 'send_signup_otp');
    fd.append('email', email);
    fd.append('mobile', mobile);
    fd.append('id_type', idType);
    fd.append('id_number', idNum);

    let res = await fetch('api.php', { method: 'POST', body: fd });
    let data = await res.json();
    alert(data.msg);

    if (data.status === 'success') {
        document.getElementById('otpVerifyArea').style.display = 'block';
        document.getElementById('otpBanner').innerText = "OTP sent to " + email + " (and " + mobile + "). Check your inbox/messages.";
        startRegOtpTimer(data.resend_wait || 30);
    }
}

async function verifyOtpStep() {
    const entered = document.getElementById('enteredOtpInput').value.trim();
    const mobile = document.getElementById('regMobile').value.trim();
    if (!/^[0-9]{6}$/.test(entered)) {
        alert("Please enter a valid 6-digit OTP.");
        return;
    }

    let fd = new FormData();
    fd.append('action', 'verify_signup_otp');
    fd.append('mobile', mobile);
    fd.append('signup_otp', entered);

    let res = await fetch('api.php', { method: 'POST', body: fd });
    let data = await res.json();
    alert(data.msg);

    if (data.status === 'success') {
        if (regOtpTimerId) clearInterval(regOtpTimerId);
        document.getElementById('step2Fields').style.display = 'block';
        document.getElementById('regMobile').readOnly = true;
        document.getElementById('idNumInput').readOnly = true;
        document.getElementById('idTypeSelect').style.pointerEvents = 'none';
        document.getElementById('enteredOtpInput').readOnly = true;
        document.getElementById('sendOtpBtn').style.display = 'none';
        const lbl = document.getElementById('regOtpTimer');
        if (lbl) lbl.textContent = '';
    }
}

function toggleForm(type) {
    document.getElementById('loginBox').style.display = (type === 'login') ? 'block' : 'none';
    document.getElementById('registerBox').style.display = (type === 'register') ? 'block' : 'none';
}
function previewImg(e) {
    let img = document.getElementById('photoPreview');
    img.src = URL.createObjectURL(e.target.files[0]);
    img.style.display = 'block';
}
async function authAjax(e, action) {
    e.preventDefault();
    const form = e.target;

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
    }

    try {
        const fd = new FormData(form);
        fd.append('action', action);

        const res = await fetch('api.php', { method: 'POST', body: fd });
        const rawText = await res.text();

        let data;
        try {
            data = JSON.parse(rawText);
        } catch (parseErr) {
            alert("Server response error:\n" + rawText.slice(0, 400));
            return;
        }

        alert(data.msg || "Completed.");
        if (data.status === 'success') {
            if (action === 'prov_login') window.location.href = 'index.php';
            else location.reload();
        }
    } catch (netErr) {
        alert("Network error while submitting: " + netErr.message);
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    }
}
</script>

<?php include 'footer.php'; ?>