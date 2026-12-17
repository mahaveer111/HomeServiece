const indiaLocations = {
    "Andhra Pradesh": {
        "cities": ["Visakhapatnam", "Vijayawada", "Guntur", "Nellore", "Kurnool", "Tirupati", "Rajahmundry", "Kakinada", "Kadapa", "Anantapur"],
        "rural": ["Anakapalle (Rural)", "Tenali (Rural)", "Machilipatnam (Rural)", "Nandyal (Rural)", "Hindupur (Rural)", "Chittoor (Rural)"]
    },
    "Arunachal Pradesh": {
        "cities": ["Itanagar", "Naharlagun", "Tawang", "Pasighat", "Ziro", "Bomdila", "Tezu"],
        "rural": ["Dirang (Rural)", "Roing (Rural)", "Namsai (Rural)", "Along (Rural)", "Khonsa (Rural)"]
    },
    "Assam": {
        "cities": ["Guwahati", "Silchar", "Dibrugarh", "Jorhat", "Nagaon", "Tinsukia", "Tezpur", "Bongaigaon"],
        "rural": ["Barpeta (Rural)", "Goalpara (Rural)", "Golaghat (Rural)", "Sibsagar (Rural)", "Karimganj (Rural)", "Nalbari (Rural)"]
    },
    "Bihar": {
        "cities": ["Patna", "Gaya", "Bhagalpur", "Muzaffarpur", "Purnia", "Darbhanga", "Bihar Sharif", "Arrah", "Begusarai"],
        "rural": ["Danapur (Rural)", "Bodh Gaya (Rural)", "Hajipur (Rural)", "Sasaram (Rural)", "Chapra (Rural)", "Motihari (Rural)", "Samastipur (Rural)"]
    },
    "Chhattisgarh": {
        "cities": ["Raipur", "Bhilai", "Bilaspur", "Korba", "Durg", "Raigarh", "Rajnandgaon", "Jagdalpur"],
        "rural": ["Dhamtari (Rural)", "Mahasamund (Rural)", "Ambikapur (Rural)", "Kanker (Rural)", "Janjgir (Rural)"]
    },
    "Goa": {
        "cities": ["Panaji", "Margao", "Vasco da Gama", "Mapusa", "Ponda", "Bicholim"],
        "rural": ["Pernem (Rural)", "Quepem (Rural)", "Canacona (Rural)", "Sanguem (Rural)"]
    },
    "Gujarat": {
        "cities": ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Gandhinagar", "Bhavnagar", "Jamnagar", "Junagadh", "Anand", "Nadiad", "Bharuch", "Vapi", "Navsari", "Mehsana", "Palanpur", "Morbi", "Surendranagar", "Bhuj", "Gandhidham", "Patan", "Godhra", "Dahod"],
        "rural": ["Dholka (Rural)", "Sanand (Rural)", "Bavla (Rural)", "Viramgam (Rural)", "Dhandhuka (Rural)", "Kalol (Rural)", "Dehgam (Rural)", "Mansa (Rural)", "Umreth (Rural)", "Khambhat (Rural)", "Dabhoi (Rural)", "Savli (Rural)", "Padra (Rural)", "Halol (Rural)", "Unjha (Rural)", "Visnagar (Rural)", "Kadi (Rural)", "Deesa (Rural)", "Gondal (Rural)", "Jetpur (Rural)", "Wankaner (Rural)", "Mahua (Rural)", "Botad (Rural)", "Veraval (Rural)", "Bardoli (Rural)", "Kamrej (Rural)", "Olpad (Rural)"]
    },
    "Haryana": {
        "cities": ["Gurugram", "Faridabad", "Panipat", "Ambala", "Yamunanagar", "Rohtak", "Hisar", "Karnal", "Sonipat", "Panchkula"],
        "rural": ["Jind (Rural)", "Sirsa (Rural)", "Bhiwani (Rural)", "Rewari (Rural)", "Narnaul (Rural)", "Palwal (Rural)"]
    },
    "Himachal Pradesh": {
        "cities": ["Shimla", "Dharamshala", "Mandi", "Solan", "Kullu", "Manali", "Baddi", "Una", "Hamirpur"],
        "rural": ["Palampur (Rural)", "Paonta Sahib (Rural)", "Nahan (Rural)", "Chamba (Rural)", "Keylong (Rural)"]
    },
    "Jharkhand": {
        "cities": ["Ranchi", "Jamshedpur", "Dhanbad", "Bokaro", "Hazaribagh", "Deoghar", "Giridih", "Ramgarh"],
        "rural": ["Chaibasa (Rural)", "Dumka (Rural)", "Medininagar (Rural)", "Ghatsila (Rural)", "Jhumri Telaiya (Rural)"]
    },
    "Karnataka": {
        "cities": ["Bengaluru", "Mysuru", "Hubballi-Dharwad", "Mangaluru", "Belagavi", "Kalaburagi", "Ballari", "Shivamogga", "Tumakuru", "Davangere", "Udupi"],
        "rural": ["Mandya (Rural)", "Hassan (Rural)", "Chikkamagaluru (Rural)", "Kolar (Rural)", "Bidar (Rural)", "Gokak (Rural)"]
    },
    "Kerala": {
        "cities": ["Thiruvananthapuram", "Kochi", "Kozhikode", "Thrissur", "Kannur", "Kollam", "Alappuzha", "Palakkad", "Malappuram"],
        "rural": ["Munnar (Rural)", "Varkala (Rural)", "Kottayam (Rural)", "Thalassery (Rural)", "Idukki (Rural)", "Wayanad (Rural)"]
    },
    "Madhya Pradesh": {
        "cities": ["Indore", "Bhopal", "Jabalpur", "Gwalior", "Ujjain", "Sagar", "Rewa", "Ratlam", "Satna", "Dewas"],
        "rural": ["Mhow (Rural)", "Nagda (Rural)", "Sehore (Rural)", "Itarsi (Rural)", "Khargone (Rural)", "Dhar (Rural)", "Vidisha (Rural)", "Chhindwara (Rural)"]
    },
    "Maharashtra": {
        "cities": ["Mumbai", "Pune", "Nagpur", "Nashik", "Thane", "Aurangabad", "Solapur", "Kolhapur", "Amravati", "Navi Mumbai", "Akola", "Jalgaon", "Latur", "Satara"],
        "rural": ["Baramati (Rural)", "Lonavala (Rural)", "Shirur (Rural)", "Panvel (Rural)", "Alibaug (Rural)", "Ratnagiri (Rural)", "Karad (Rural)", "Shirdi (Rural)", "Sangamner (Rural)"]
    },
    "Manipur": {
        "cities": ["Imphal", "Thoubal", "Bishnupur", "Churachandpur", "Ukhrul"],
        "rural": ["Kakching (Rural)", "Senapati (Rural)", "Tamenglong (Rural)", "Moirang (Rural)"]
    },
    "Meghalaya": {
        "cities": ["Shillong", "Tura", "Jowai", "Nongstoin", "Baghmara"],
        "rural": ["Cherrapunji (Rural)", "Williamnagar (Rural)", "Resubelpara (Rural)", "Mairang (Rural)"]
    },
    "Mizoram": {
        "cities": ["Aizawl", "Lunglei", "Champhai", "Serchhip", "Kolasib"],
        "rural": ["Lawngtlai (Rural)", "Siaha (Rural)", "Mamit (Rural)", "Khawzawl (Rural)"]
    },
    "Nagaland": {
        "cities": ["Kohima", "Dimapur", "Mokokchung", "Tuensang", "Wokha", "Zunheboto"],
        "rural": ["Mon (Rural)", "Phek (Rural)", "Peren (Rural)", "Longleng (Rural)"]
    },
    "Odisha": {
        "cities": ["Bhubaneswar", "Cuttack", "Rourkela", "Berhampur", "Sambalpur", "Puri", "Balasore", "Bhadrak"],
        "rural": ["Jajpur (Rural)", "Kendrapara (Rural)", "Angul (Rural)", "Koraput (Rural)", "Baripada (Rural)"]
    },
    "Punjab": {
        "cities": ["Ludhiana", "Amritsar", "Jalandhar", "Patiala", "Bathinda", "Mohali", "Pathankot", "Hoshiarpur", "Moga"],
        "rural": ["Khanna (Rural)", "Abohar (Rural)", "Firozpur (Rural)", "Gurdaspur (Rural)", "Barnala (Rural)", "Sangrur (Rural)"]
    },
    "Rajasthan": {
        "cities": ["Jaipur", "Jodhpur", "Udaipur", "Kota", "Ajmer", "Bikaner", "Alwar", "Sikar", "Bhilwara", "Sri Ganganagar", "Bharatpur", "Pali"],
        "rural": ["Amer (Rural)", "Chomu (Rural)", "Mount Abu (Rural)", "Nathdwara (Rural)", "Jaisalmer (Rural)", "Barmer (Rural)", "Nagaur (Rural)", "Jhunjhunu (Rural)", "Chittorgarh (Rural)"]
    },
    "Sikkim": {
        "cities": ["Gangtok", "Namchi", "Gyalshing", "Mangan", "Rongpo"],
        "rural": ["Pelling (Rural)", "Ravangla (Rural)", "Jorethang (Rural)", "Soreng (Rural)"]
    },
    "Tamil Nadu": {
        "cities": ["Chennai", "Coimbatore", "Madurai", "Tiruchirappalli", "Salem", "Tirunelveli", "Tiruppur", "Erode", "Vellore", "Thoothukudi"],
        "rural": ["Pollachi (Rural)", "Kumbakonam (Rural)", "Dindigul (Rural)", "Thanjavur (Rural)", "Nagercoil (Rural)", "Hosur (Rural)"]
    },
    "Telangana": {
        "cities": ["Hyderabad", "Warangal", "Nizamabad", "Karimnagar", "Khammam", "Ramagundam", "Mahbubnagar", "Nalgonda"],
        "rural": ["Siddipet (Rural)", "Mancherial (Rural)", "Adilabad (Rural)", "Suryapet (Rural)", "Vikarabad (Rural)"]
    },
    "Tripura": {
        "cities": ["Agartala", "Udaipur", "Dharmanagar", "Kailasahar", "Belonia"],
        "rural": ["Ambassa (Rural)", "Khowai (Rural)", "Teliamura (Rural)", "Santirbazar (Rural)"]
    },
    "Uttar Pradesh": {
        "cities": ["Lucknow", "Kanpur", "Ghaziabad", "Agra", "Varanasi", "Meerut", "Prayagraj", "Bareilly", "Noida", "Gorakhpur", "Aligarh", "Moradabad", "Jhansi", "Saharanpur"],
        "rural": ["Barabanki (Rural)", "Unnao (Rural)", "Rae Bareli (Rural)", "Jaunpur (Rural)", "Azamgarh (Rural)", "Mathura (Rural)", "Ayodhya (Rural)", "Basti (Rural)", "Sultanpur (Rural)"]
    },
    "Uttarakhand": {
        "cities": ["Dehradun", "Haridwar", "Haldwani", "Roorkee", "Rudrapur", "Kashipur", "Rishikesh", "Nainital"],
        "rural": ["Mussoorie (Rural)", "Almora (Rural)", "Pauri (Rural)", "Pithoragarh (Rural)", "Tehri (Rural)"]
    },
    "West Bengal": {
        "cities": ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri", "Bardhaman", "Malda", "Kharagpur", "Haldia"],
        "rural": ["Bolpur (Rural)", "Baharampur (Rural)", "Krishnanagar (Rural)", "Purulia (Rural)", "Bankura (Rural)", "Jalpaiguri (Rural)"]
    },
    "Andaman and Nicobar Islands": {
        "cities": ["Sri Vijaya Puram (Port Blair)", "Diglipur", "Rangat", "Mayabunder"],
        "rural": ["Havelock / Swaraj Dweep (Rural)", "Neil / Shaheed Dweep (Rural)", "Car Nicobar (Rural)"]
    },
    "Chandigarh": {
        "cities": ["Chandigarh"],
        "rural": ["Mani Majra (Rural)", "Daria (Rural)", "Behlana (Rural)", "Kaimbwala (Rural)"]
    },
    "Dadra and Nagar Haveli and Daman and Diu": {
        "cities": ["Daman", "Diu", "Silvassa"],
        "rural": ["Khanvel (Rural)", "Naroli (Rural)", "Varkund (Rural)", "Nani Daman (Rural)"]
    },
    "Delhi": {
        "cities": ["New Delhi", "North Delhi", "South Delhi", "East Delhi", "West Delhi", "Dwarka", "Rohini", "Saket", "Karol Bagh", "Janakpuri"],
        "rural": ["Najafgarh (Rural)", "Narela (Rural)", "Alipur (Rural)", "Mehrauli (Rural)", "Bawana (Rural)"]
    },
    "Jammu and Kashmir": {
        "cities": ["Srinagar", "Jammu", "Anantnag", "Baramulla", "Sopore", "Kathua", "Udhampur"],
        "rural": ["Pahalgam (Rural)", "Gulmarg (Rural)", "Kupwara (Rural)", "Pulwama (Rural)", "Rajouri (Rural)"]
    },
    "Ladakh": {
        "cities": ["Leh", "Kargil"],
        "rural": ["Nubra (Rural)", "Diskit (Rural)", "Zanskar (Rural)", "Drass (Rural)"]
    },
    "Lakshadweep": {
        "cities": ["Kavaratti", "Agatti", "Minicoy", "Amini"],
        "rural": ["Andrott (Rural)", "Kadmat (Rural)", "Kalpeni (Rural)"]
    },
    "Puducherry": {
        "cities": ["Puducherry", "Karaikal", "Mahe", "Yanam"],
        "rural": ["Villianur (Rural)", "Bahour (Rural)", "Ariyankuppam (Rural)"]
    }
};

function populateAreaSelect(stVal, areaId, selArea = "", mode = "provider") {
    const aEl = document.getElementById(areaId);
    if (!aEl) return;

    const allOption = (mode === "all")
        ? `<option value="">-- All Cities & Rural Areas --</option>`
        : `<option value="">-- Select City or Rural Area --</option>`;

    if (!stVal || !indiaLocations[stVal]) {
        if (mode === "all") {
            let html = allOption;
            Object.keys(indiaLocations).sort().forEach(st => {
                const d = indiaLocations[st];
                html += `<optgroup label="${st} - Cities">` +
                    d.cities.map(c => `<option value="${c}" ${c === selArea ? 'selected' : ''}>${c}</option>`).join('') +
                    `</optgroup><optgroup label="${st} - Rural">` +
                    d.rural.map(r => `<option value="${r}" ${r === selArea ? 'selected' : ''}>${r}</option>`).join('') +
                    `</optgroup>`;
            });
            aEl.innerHTML = html;
        } else {
            aEl.innerHTML = `<option value="">-- Select State First --</option>`;
        }
        return;
    }

    const d = indiaLocations[stVal];
    aEl.innerHTML =
        allOption +
        `<optgroup label="Major Cities">` +
        d.cities.map(c => `<option value="${c}" ${c === selArea ? 'selected' : ''}>${c}</option>`).join('') +
        `</optgroup><optgroup label="Rural Areas / Talukas">` +
        d.rural.map(r => `<option value="${r}" ${r === selArea ? 'selected' : ''}>${r}</option>`).join('') +
        `</optgroup>`;
}

function initProviderLocation(stateId, areaId, defState = "Gujarat", defArea = "Ahmedabad") {
    const sEl = document.getElementById(stateId);
    const aEl = document.getElementById(areaId);
    if (!sEl || !aEl) return;

    sEl.innerHTML = `<option value="">-- Select State / UT --</option>` +
        Object.keys(indiaLocations).sort().map(st =>
            `<option value="${st}" ${st === defState ? 'selected' : ''}>${st}</option>`
        ).join('');

    sEl.onchange = () => populateAreaSelect(sEl.value, areaId, "", "provider");
    populateAreaSelect(defState, areaId, defArea, "provider");
}

function initStateAndArea(stateId, areaId, defState = "", defArea = "") {
    const sEl = document.getElementById(stateId);
    const aEl = document.getElementById(areaId);
    if (!sEl || !aEl) return;

    const isFilter = (stateId === 'fltState');
    const firstOpt = isFilter ? `<option value="">-- All States / UTs --</option>` : `<option value="">-- Select State / UT --</option>`;

    sEl.innerHTML = firstOpt +
        Object.keys(indiaLocations).sort().map(st =>
            `<option value="${st}" ${st === defState ? 'selected' : ''}>${st}</option>`
        ).join('');

    const mode = isFilter ? "all" : "provider";
    sEl.onchange = () => populateAreaSelect(sEl.value, areaId, "", mode);
    populateAreaSelect(defState, areaId, defArea, mode);
}

function copyText(text, label) {
    navigator.clipboard.writeText(text);
    alert(label + " Copied: " + text);
}