from flask import Flask, render_template, request, redirect, url_for
import mysql.connector

app = Flask(__name__)

db_config = {
    'user': 'root',
    'password': '',
    'host': 'localhost',
    'database': 'cdss_db'
}

@app.route('/')
def home():
    return redirect(url_for('assessment'))

@app.route('/assessment', methods=['GET', 'POST'])
def assessment():
    if request.method == 'POST':
        data = request.form
        conn = mysql.connector.connect(**db_config)
        cursor = conn.cursor()
        cursor.execute("""
            INSERT INTO patients (patient_id, age, gender, weight, height, sbp, dbp, hr, diabetes, smoking, family_cvd, target_organ, hyperlipidemia, ckd)
            VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
        """, (
            data.get('patient_id'), data.get('age'), data.get('gender'),
            data.get('weight'), data.get('height'), data.get('sbp'), data.get('dbp'), data.get('hr'),
            int(bool(data.get('diabetes'))), int(bool(data.get('smoking'))), int(bool(data.get('family_cvd'))),
            int(bool(data.get('target_organ'))), int(bool(data.get('hyperlipidemia'))), int(bool(data.get('ckd')))
        ))
        conn.commit()
        cursor.close()
        conn.close()
        return render_template('assessment.html', success=True)
    return render_template('assessment.html')

@app.route('/decision')
def decision():
    return render_template('decision.html')

@app.route('/history')
def history():
    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT * FROM patients ORDER BY created_at DESC LIMIT 20")
    patients = cursor.fetchall()
    cursor.close()
    conn.close()
    return render_template('history.html', patients=patients)

@app.route('/analytics')
def analytics():
    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor()
    cursor.execute("SELECT COUNT(*), AVG(age), AVG(sbp), AVG(dbp) FROM patients")
    count, avg_age, avg_sbp, avg_dbp = cursor.fetchone()
    cursor.close()
    conn.close()
    return render_template('analytics.html', stats={
        'count': count, 'avg_age': avg_age, 'avg_sbp': avg_sbp, 'avg_dbp': avg_dbp
    })

if __name__ == '__main__':
    app.run(debug=True)