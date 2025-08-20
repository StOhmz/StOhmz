// Tab switching logic
function showTab(tabId) {
    document.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelector('button.tab[onclick="showTab(\'' + tabId + '\')"]').classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

// Example processPatient function
function processPatient() {
    // Get values
    const pid = document.getElementById('patientId').value;
    const age = document.getElementById('age').value;
    const gender = document.getElementById('gender').value;
    const weight = document.getElementById('weight').value;
    const height = document.getElementById('height').value;
    const sbp = document.getElementById('systolicBP').value;
    const dbp = document.getElementById('diastolicBP').value;
    const hr = document.getElementById('heartRate').value;
    // Risk factors
    const riskFactors = [];
    ['diabetes','smoking','familyHistory','organDamage','hyperlipidemia','chronicKidney'].forEach(id => {
        if(document.getElementById(id).checked) riskFactors.push(document.getElementById(id).labels[0].innerText);
    });

    // Simple risk assessment for demo
    let assessment = `<b>Patient ID:</b> ${pid}<br>
        <b>Age:</b> ${age}<br>
        <b>Gender:</b> ${gender}<br>
        <b>Weight:</b> ${weight} kg<br>
        <b>Height:</b> ${height} m<br>
        <b>Systolic BP:</b> ${sbp} mmHg<br>
        <b>Diastolic BP:</b> ${dbp} mmHg<br>
        <b>Heart Rate:</b> ${hr} bpm<br>
        <b>Risk Factors:</b> ${riskFactors.length ? riskFactors.join(', ') : 'None'}<br>`;

    if (sbp >= 140 || dbp >= 90) {
        assessment += `<div style="color:red"><b>Hypertension Detected!</b></div>`;
    } else {
        assessment += `<div style="color:green"><b>Blood Pressure Normal.</b></div>`;
    }

    document.getElementById('assessmentResults').innerHTML = assessment;
    showTab('results');
}

// Responsive tab initialization
document.addEventListener('DOMContentLoaded', function() {
    // Show only the first tab on load
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.getElementById('assessment').classList.add('active');
});