"""
Royal Event - Modern Event Registration & Management System
Design Update: Remove top white header bar, clean seamless dark slate theme
Admin Credentials: Username: TVKSN | Password: Tvk@2006
"""

import streamlit as st
import sqlite3
import pandas as pd
import os
import datetime
import random
import hashlib

# Page Configuration
st.set_page_config(
    page_title="Royal Event | Tamil Nadu Event System",
    page_icon="👑",
    layout="wide",
    initial_sidebar_state="expanded"
)

# Custom Clean & Professional CSS Styling
CUSTOM_CSS = """
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap');

html, body, [class*="css"] {
    font-family: 'Inter', 'Poppins', sans-serif;
}

h1, h2, h3, .royal-heading {
    letter-spacing: 0.5px;
}

/* Background - Pleasant & Elegant Modern Slate Navy */
.stApp {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
    color: #f8fafc !important;
}

/* REMOVE WHITE TOP HEADER BAR & DECORATION */
header[data-testid="stHeader"], [data-testid="stHeader"], .stAppHeader {
    background-color: transparent !important;
    background: transparent !important;
}

div[data-testid="stDecoration"] {
    display: none !important;
}

.block-container {
    padding-top: 2rem !important;
}

/* Sidebar styling - Clean Dark Slate */
[data-testid="stSidebar"] {
    background: #0f172a;
    border-right: 2px solid #334155;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.5);
}

[data-testid="stSidebar"] *, [data-testid="stSidebar"] label, [data-testid="stSidebar"] span, [data-testid="stSidebar"] p {
    color: #f8fafc !important;
    font-size: 1rem !important;
    font-weight: 600 !important;
}

/* Clean Professional Glassmorphism Cards */
.royal-glass-card {
    background: rgba(30, 41, 59, 0.92);
    border: 1.5px solid #334155;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    margin-bottom: 22px;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.royal-glass-card:hover {
    border-color: #3b82f6;
    transform: translateY(-2px);
}

.text-gold {
    color: #fbbf24 !important;
    font-weight: 700;
}

.gold-gradient-text {
    color: #3b82f6;
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

/* Form Labels & Titles - High Contrast White */
label, [data-testid="stWidgetLabel"], [data-testid="stWidgetLabel"] p, [data-testid="stWidgetLabel"] span {
    color: #f8fafc !important;
    font-size: 1.05rem !important;
    font-weight: 600 !important;
    margin-bottom: 6px !important;
}

/* Input Fields - Clean White Boxes with Dark Readable Text */
input, textarea, select, div[data-baseweb="input"], div[data-baseweb="select"] * {
    color: #0f172a !important;
    font-weight: 600 !important;
    font-size: 1rem !important;
}

div[data-baseweb="input"], div[data-baseweb="select"] {
    background-color: #ffffff !important;
    border: 1.5px solid #94a3b8 !important;
    border-radius: 10px !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
}

/* UPLOADER OPTION - COOL ROYAL BLUE & CRISP CONTRAST */
[data-testid="stFileUploader"] {
    background: rgba(30, 41, 59, 0.95) !important;
    border: 2.5px dashed #3b82f6 !important;
    border-radius: 14px !important;
    padding: 20px !important;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3) !important;
}

[data-testid="stFileUploader"] section {
    background: #1e293b !important;
    border: 1.5px solid #3b82f6 !important;
    border-radius: 10px !important;
    padding: 18px !important;
}

[data-testid="stFileUploader"] span, 
[data-testid="stFileUploader"] p, 
[data-testid="stFileUploader"] small, 
[data-testid="stFileUploader"] div {
    color: #f8fafc !important;
    font-weight: 600 !important;
}

/* Uploader Browse Button - Vibrant Royal Blue */
[data-testid="stFileUploader"] button {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    font-size: 1rem !important;
    border-radius: 20px !important;
    padding: 8px 24px !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.5) !important;
}

[data-testid="stFileUploader"] button * {
    color: #ffffff !important;
    font-weight: 700 !important;
}

/* Form Submit Button - Elegant Royal Blue */
.stFormSubmitButton > button, div[data-testid="stFormSubmitButton"] > button {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    font-weight: 800 !important;
    font-size: 1.15rem !important;
    border: none !important;
    border-radius: 25px !important;
    padding: 14px 36px !important;
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5) !important;
    transition: all 0.2s ease !important;
}

.stFormSubmitButton > button * {
    color: #ffffff !important;
    font-weight: 800 !important;
}

.stFormSubmitButton > button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.7) !important;
}

/* Splash Landing Screen Logo Button */
.entry-logo-btn button {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    font-size: 1.4rem !important;
    font-weight: 800 !important;
    padding: 18px 42px !important;
    border-radius: 40px !important;
    box-shadow: 0 8px 30px rgba(37, 99, 235, 0.6) !important;
    border: 2px solid #60a5fa !important;
}

/* Event Image Cards */
.event-img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    border-radius: 12px;
    border: 1.5px solid #475569;
    margin-bottom: 12px;
}

/* Stat Cards */
[data-testid="stMetric"] {
    background: #1e293b;
    border: 1.5px solid #334155;
    border-radius: 14px;
    padding: 14px 18px;
}

[data-testid="stMetricValue"] {
    color: #60a5fa !important;
    font-size: 2.2rem !important;
    font-weight: 800 !important;
}

/* Expander Style inside Cards */
[data-testid="stExpander"] {
    background: #1e293b !important;
    border: 1.5px solid #3b82f6 !important;
    border-radius: 12px !important;
    margin-top: 12px !important;
}

[data-testid="stExpander"] summary p {
    color: #60a5fa !important;
    font-weight: 700 !important;
    font-size: 1.05rem !important;
}

/* Digital Pass Container */
.ticket-container {
    background: #1e293b;
    border: 2px solid #3b82f6;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
}
</style>
"""
st.markdown(CUSTOM_CSS, unsafe_allow_html=True)

# Database Connection & Initialization
DB_FILE = "royal_event.db"

def get_db_connection():
    conn = sqlite3.connect(DB_FILE, check_same_thread=False)
    conn.row_factory = sqlite3.Row
    return conn

def init_db():
    conn = get_db_connection()
    cursor = conn.cursor()
    
    cursor.execute("""
        CREATE TABLE IF NOT EXISTS events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            event_name TEXT NOT NULL,
            category TEXT NOT NULL,
            description TEXT NOT NULL,
            event_date TEXT NOT NULL,
            event_time TEXT NOT NULL,
            venue TEXT NOT NULL,
            fee REAL NOT NULL DEFAULT 20000.00,
            available_seats INTEGER NOT NULL DEFAULT 100,
            image TEXT DEFAULT 'default_event.jpg',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    """)
    
    cursor.execute("""
        CREATE TABLE IF NOT EXISTS participants (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            registration_id TEXT UNIQUE NOT NULL,
            fullname TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            dob TEXT NOT NULL,
            gender TEXT NOT NULL,
            college TEXT NOT NULL,
            department TEXT NOT NULL,
            year TEXT NOT NULL,
            event_id INTEGER NOT NULL,
            food_preference TEXT NOT NULL,
            address TEXT NOT NULL,
            emergency_contact TEXT NOT NULL,
            photo TEXT DEFAULT 'default_user.png',
            registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
        );
    """)
    
    cursor.execute("SELECT COUNT(*) FROM events")
    if cursor.fetchone()[0] == 0:
        tn_events = [
            (1, 'Grand Marriage & Reception Expo 2026', 'Marriage & Reception', 'A grand showcase of traditional & luxury wedding halls, catering services, decor, and reception planning in Tamil Nadu.', '2026-09-12', '10:00:00', 'Royal Palace Convention Hall, ECR, Chennai', 100000.00, 150, 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80'),
            (2, 'Royal Kids Birthday & Family Gala Night', 'Birthday & Family Parties', 'Celebrate grand family birthday bashes with live entertainment, magic shows, gourmet food, and kids games.', '2026-09-20', '17:00:00', 'Le Royal Meridien, Guindy, Chennai', 35000.00, 100, 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=600&q=80'),
            (3, 'Tamil Nadu Academic & Student Symposium', 'Academic & Symposium', 'State-level academic research paper presentations, project expos, and student innovation awards for college and school students.', '2026-10-02', '09:00:00', 'Anna University Auditorium, Guindy, Chennai', 20000.00, 200, 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80'),
            (4, 'Traditional Cultural & Community Fest', 'Cultural & Community Fest', 'Vibrant community gathering featuring traditional Tamil music, folk dance performances, authentic food stalls, and family fun.', '2026-10-15', '08:30:00', 'Tamukkam Convention Grounds, Madurai', 25000.00, 300, 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=600&q=80'),
            (5, 'Chennai AI & Web Coding Workshop', 'Workshops & Training', 'Hands-on practical coding workshop for students and beginners on building Web Applications, AI tools, and Python projects.', '2026-11-05', '09:30:00', 'CODISSIA Trade Fair Complex, Avinashi Road, Coimbatore', 50000.00, 80, 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=600&q=80'),
            (6, 'TN Youth Startup & Innovation Expo', 'Exhibition & Expos', 'Connect with entrepreneurs, investors, local business champions, and showcase innovative research projects across Tamil Nadu.', '2026-11-18', '10:00:00', 'Royal Convention Center, Cantonment, Trichy', 75000.00, 250, 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=600&q=80')
        ]
        cursor.executemany("INSERT INTO events (id, event_name, category, description, event_date, event_time, venue, fee, available_seats, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", tn_events)
        
        sample_participants = [
            (1, 'REG-2026-8812A', 'Karthik Subramanian', 'karthik.s@example.com', '+91 98765-43210', '1998-04-12', 'Male', 'Anna University, Chennai', 'Computer Science', 'Final Year', 3, 'Non-Vegetarian', '104 ECR Main Road, Chennai', '+91 98765-00000', 'default_user.png'),
            (2, 'REG-2026-9430B', 'Ananya Sundaram', 'ananya.s@example.com', '+91 98400-11223', '2001-09-25', 'Female', 'PSG College of Technology, Coimbatore', 'Electronics', '3rd Year', 1, 'Vegetarian', '45 Avinashi Road, Coimbatore', '+91 98400-11111', 'default_user.png')
        ]
        cursor.executemany("INSERT INTO participants (id, registration_id, fullname, email, phone, dob, gender, college, department, year, event_id, food_preference, address, emergency_contact, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", sample_participants)
        
    conn.commit()
    conn.close()

init_db()

# Session State Flags
if 'entered_app' not in st.session_state:
    st.session_state['entered_app'] = False

if 'admin_logged_in' not in st.session_state:
    st.session_state['admin_logged_in'] = False

def generate_reg_id():
    return f"REG-2026-{str(hashlib.md5(str(random.random()).encode()).hexdigest()[:5]).upper()}"

# STEP 1: LANDING GATE (Click Logo to Enter)
if not st.session_state['entered_app']:
    st.markdown("<br><br>", unsafe_allow_html=True)
    st.markdown("""
    <div style="text-align: center; padding: 50px 20px;" class="royal-glass-card">
        <div style="font-size: 4.5rem; margin-bottom: 10px;">👑</div>
        <h1 class="gold-gradient-text" style="font-size: 3.5rem; margin-bottom: 10px;">ROYAL EVENT</h1>
        <div style="font-size: 1.2rem; color: #60a5fa; font-weight: 700; letter-spacing: 1px; margin-bottom: 25px;">
            TAMIL NADU MARRIAGE, BIRTHDAY & ACADEMIC BOOKING PLATFORM
        </div>
        <p style="color: #f8fafc; font-size: 1.15rem; max-width: 700px; margin: 0 auto 35px auto; font-weight: 500;">
            Welcome to Royal Event. Click the official Royal Logo button below to enter the portal and choose your event details.
        </p>
    </div>
    """, unsafe_allow_html=True)
    
    c_left, c_mid, c_right = st.columns([1, 2, 1])
    with c_mid:
        st.markdown("<div class='entry-logo-btn'>", unsafe_allow_html=True)
        if st.button("👑 CLICK LOGO TO ENTER PLATFORM 👑", use_container_width=True):
            st.session_state['entered_app'] = True
            st.rerun()
        st.markdown("</div>", unsafe_allow_html=True)
        
    st.stop()

# STEP 2: MAIN APPLICATION AFTER CLICKING LOGO ENTER GATE

# Sidebar Navigation
st.sidebar.markdown("""
<div style="text-align: center; padding: 12px 0; border-bottom: 1px solid #334155; margin-bottom: 15px;">
    <div style="font-size: 2rem; line-height: 1;">👑</div>
    <h2 style="color: #ffffff; margin: 5px 0 0 0; font-weight: 800; letter-spacing: 1px;"><span style="color:#ffffff;">ROYAL</span> <span style="color:#3b82f6;">EVENT</span></h2>
    <p style="color: #94a3b8; font-size: 0.9rem; margin-top: 4px; font-weight: 600;">TAMIL NADU BOOKING</p>
</div>
""", unsafe_allow_html=True)

nav_choice = st.sidebar.radio(
    "Navigation Menu",
    ["🏠 Home", "ℹ️ About Us", "📅 Events & Hall Booking", "📝 Register Delegate / Booking Pass", "🔍 Pass Lookup", "✉️ Contact HQ", "🔐 Admin Portal"],
    index=0
)

st.sidebar.markdown("---")
st.sidebar.markdown("""
<div style="font-size: 0.85rem; color: #94a3b8; text-align: center; font-weight: 500; background: rgba(30,41,59,0.8); padding: 10px; border-radius: 10px; border: 1px solid #334155;">
    © 2026 <b style="color:#60a5fa;">Royal Event Platform</b><br>
    Tamil Nadu Convention & Party Control
</div>
""", unsafe_allow_html=True)

# PAGE 1: HOME
if nav_choice == "🏠 Home":
    st.markdown("""
    <div class="royal-glass-card" style="text-align: center; padding: 35px 20px;">
        <div style="font-size: 1.8rem; margin-bottom: 8px;">👑</div>
        <span style="background: #2563eb; color: #ffffff; padding: 6px 20px; border-radius: 20px; font-size: 0.95rem; font-weight: 700; letter-spacing: 0.5px;">
            TAMIL NADU EVENT MANAGEMENT
        </span>
        <h1 class="gold-gradient-text" style="font-size: 2.8rem; margin-top: 18px;">Marriage, Birthday, Academic & Cultural Events</h1>
        <p style="color: #f8fafc; max-width: 850px; margin: 15px auto; font-size: 1.15rem; font-weight: 500; line-height: 1.6;">
            Book hall passes, register for academic symposiums, celebrate family birthdays, marriages, cultural fests, and coding workshops across <b>Chennai, Coimbatore, Madurai, Trichy, and Salem</b>.
        </p>
        <div style="margin-top: 15px; font-size: 1.05rem; color: #60a5fa; font-weight: 600;">
            📍 CHENNAI • COIMBATORE • MADURAI • TRICHY • SALEM | PRICE RANGE: ₹20,000 - ₹1,00,000
        </div>
    </div>
    """, unsafe_allow_html=True)
    
    conn = get_db_connection()
    total_events = conn.execute("SELECT COUNT(*) FROM events").fetchone()[0]
    total_participants = conn.execute("SELECT COUNT(*) FROM participants").fetchone()[0]
    conn.close()

    col1, col2, col3, col4 = st.columns(4)
    col1.metric("Active Bookings", f"{total_events} Events")
    col2.metric("Passes Issued", f"{total_participants}+")
    col3.metric("Price Range", "₹20K - ₹1,00K")
    col4.metric("Satisfaction Score", "99.9%")
    
    st.markdown("<br><h2 style='color:#60a5fa;'>Featured Tamil Nadu Events & Celebrations</h2>", unsafe_allow_html=True)
    
    conn = get_db_connection()
    events = conn.execute("SELECT * FROM events LIMIT 3").fetchall()
    conn.close()
    
    cols = st.columns(3)
    for idx, ev in enumerate(events):
        with cols[idx]:
            img_url = ev['image'] if ev['image'].startswith('http') else 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80'
            st.markdown(f"""
            <div class="royal-glass-card">
                <img src="{img_url}" class="event-img" alt="Event Cover">
                <span style="background:rgba(59,130,246,0.2); color:#60a5fa; padding:4px 12px; border-radius:10px; font-size:0.85rem; font-weight:700;">{ev['category']}</span>
                <h3 style="color:#fff; font-size:1.25rem; margin: 10px 0;">{ev['event_name']}</h3>
                <p style="color:#94a3b8; font-size:0.95rem;">{ev['description'][:95]}...</p>
                <p style="color:#60a5fa; font-size:0.95rem; font-weight:600;">📍 {ev['venue']}</p>
                <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #334155; padding-top:10px; margin-top:10px;">
                    <span style="color:#fff; font-weight:800; font-size:1.3rem;">₹{ev['fee']:,.2f}</span>
                    <span style="background:#16a34a; color:#fff; padding:3px 10px; border-radius:12px; font-size:0.85rem; font-weight:700;">{ev['available_seats']} Seats Left</span>
                </div>
            </div>
            """, unsafe_allow_html=True)

# PAGE 2: ABOUT US
elif nav_choice == "ℹ️ About Us":
    st.markdown("<h1 class='gold-gradient-text'>About Royal Event Platform</h1>", unsafe_allow_html=True)
    
    st.markdown("""
    <div class="royal-glass-card">
        <h3 style="color:#fff;">Neighbourhood Friendly & Academic Event Booking</h3>
        <p style="color:#f8fafc; font-size:1.1rem; line-height:1.6;">
            Royal Event is designed to cater to both student academic needs and family celebrations across Tamil Nadu. Whether you are hosting a <b>marriage reception, birthday function, college symposium, traditional cultural fest, or AI workshop</b>, our system manages instant pass issuance and contactless entry with budget tiers between <b>₹20,000 to ₹1,00,000</b>.
        </p>
    </div>
    """, unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    with col1:
        st.markdown("""
        <div class="royal-glass-card">
            <h4 style="color:#60a5fa;">🎯 Family & Student Centric</h4>
            <p style="color:#f8fafc; font-size:1rem;">Providing easy registration for families, neighborhood groups, school/college academic events, and professional workshops.</p>
        </div>
        """, unsafe_allow_html=True)
    with col2:
        st.markdown("""
        <div class="royal-glass-card">
            <h4 style="color:#60a5fa;">📍 All Over Tamil Nadu</h4>
            <p style="color:#f8fafc; font-size:1rem;">Bookings and hall pass management available across Chennai, Madurai, Coimbatore, Trichy, Salem, and Pondicherry.</p>
        </div>
        """, unsafe_allow_html=True)

# PAGE 3: EVENTS & HALL BOOKING CATALOGUE (WITH DIRECT CLICK TO FILL DETAILS)
elif nav_choice == "📅 Events & Hall Booking":
    st.markdown("<h1 class='gold-gradient-text'>Tamil Nadu Events & Function Catalogue</h1>", unsafe_allow_html=True)
    st.markdown("<p style='color:#f8fafc; font-size:1.1rem; font-weight:500;'>Click '🎟️ Click Here to Fill Details & Book Pass' on any event card below to open its instant booking form!</p>", unsafe_allow_html=True)
    
    conn = get_db_connection()
    categories = ["All Categories"] + [row[0] for row in conn.execute("SELECT DISTINCT category FROM events").fetchall()]
    
    filter_col1, filter_col2 = st.columns([2, 2])
    with filter_col1:
        selected_cat = st.selectbox("Filter Category", categories)
    with filter_col2:
        search_query = st.text_input("Search Events / City Venue", placeholder="Search Chennai, Madurai, Marriage, Birthday, College...")
    
    query = "SELECT * FROM events WHERE 1=1"
    params = []
    if selected_cat != "All Categories":
        query += " AND category = ?"
        params.append(selected_cat)
    if search_query:
        query += " AND (event_name LIKE ? OR venue LIKE ? OR description LIKE ?)"
        params.extend([f"%{search_query}%", f"%{search_query}%", f"%{search_query}%"])
    query += " ORDER BY event_date ASC"
    
    events = conn.execute(query, params).fetchall()
    conn.close()
    
    st.markdown(f"Showing **{len(events)}** active events & functions in Tamil Nadu.")
    
    for ev in events:
        with st.container():
            img_url = ev['image'] if ev['image'].startswith('http') else 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80'
            st.markdown(f"""
            <div class="royal-glass-card">
                <div style="display:grid; grid-template-columns: 220px 1fr; gap:18px; align-items:center;">
                    <img src="{img_url}" class="event-img" style="margin:0; height:150px;" alt="Cover">
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="background:rgba(59,130,246,0.2); color:#60a5fa; padding:4px 14px; border-radius:12px; font-size:0.85rem; font-weight:700;">{ev['category']}</span>
                            <h3 style="color:#60a5fa; margin:0; font-size:1.8rem; font-weight:800;">₹{ev['fee']:,.2f}</h3>
                        </div>
                        <h2 style="color:#fff; font-size:1.5rem; margin-top:6px;">{ev['event_name']}</h2>
                        <p style="color:#94a3b8; margin-top:6px; font-size:1rem;">{ev['description']}</p>
                        <div style="color:#60a5fa; font-size:0.95rem; font-weight:600;">
                            📅 <b>Date:</b> {ev['event_date']} &nbsp;|&nbsp; ⏰ <b>Time:</b> {ev['event_time']} &nbsp;|&nbsp; 📍 <b>Venue:</b> {ev['venue']}
                        </div>
                    </div>
                </div>
            </div>
            """, unsafe_allow_html=True)
            
            # DIRECT CLICK FORM EXPANDER FOR THIS SPECIFIC EVENT
            is_family_event = ev['category'] in ["Marriage & Reception", "Birthday & Family Parties", "Cultural & Community Fest"]
            
            with st.expander(f"🎟️ Click Here to Fill Details & Book Pass for: {ev['event_name']}"):
                if is_family_event:
                    st.success(f"💍 **Family & Guest Booking Form** for {ev['event_name']}")
                else:
                    st.info(f"🎓 **Student & Academic Booking Form** for {ev['event_name']}")
                    
                with st.form(f"instant_form_{ev['id']}"):
                    st.markdown("<h4 style='color:#60a5fa;'>👤 Personal Contact Details</h4>", unsafe_allow_html=True)
                    c1, c2 = st.columns(2)
                    with c1:
                        fn = st.text_input("Full Name *", key=f"fn_{ev['id']}", placeholder="e.g. Karthik Subramanian")
                        em = st.text_input("Email Address *", key=f"em_{ev['id']}", placeholder="karthik@example.com")
                        ph = st.text_input("Phone Number *", key=f"ph_{ev['id']}", placeholder="+91 98765-43210")
                    with c2:
                        db = st.date_input("Date of Birth", datetime.date(2000, 1, 1), key=f"db_{ev['id']}")
                        gn = st.selectbox("Gender *", ["Male", "Female", "Other"], key=f"gn_{ev['id']}")
                        
                    if is_family_event:
                        st.markdown("<h4 style='color:#60a5fa;'>💍 Family & Guest Details</h4>", unsafe_allow_html=True)
                        c3, c4 = st.columns(2)
                        with c3:
                            g_cnt = st.number_input("Attending Family / Guest Count (Up to 15,000) *", min_value=1, max_value=15000, value=2, key=f"gc_{ev['id']}")
                            clg = st.text_input("Family Name / Relation *", key=f"clg_{ev['id']}", placeholder="e.g. Subramanian Family / Groom Guest")
                        with c4:
                            dpt = "Family / Community Member"
                            yr = "Guest Delegate"
                            fp = st.selectbox("Food Preference *", ["South Indian Traditional Feast", "Non-Vegetarian", "Vegetarian", "Vegan"], key=f"fp_{ev['id']}")
                    else:
                        st.markdown("<h4 style='color:#60a5fa;'>🎓 Student Details</h4>", unsafe_allow_html=True)
                        c3, c4 = st.columns(2)
                        with c3:
                            clg = st.text_input("College / School Name *", key=f"clg_{ev['id']}", placeholder="e.g. Anna University, Chennai")
                            dpt = st.text_input("Department / Branch *", key=f"dpt_{ev['id']}", placeholder="e.g. Computer Science Engineering")
                        with c4:
                            yr = st.selectbox("Year of Study / Role *", ["1st Year", "2nd Year", "3rd Year", "Final Year", "Research Scholar", "Faculty / Alumni"], key=f"yr_{ev['id']}")
                            fp = st.selectbox("Food Preference *", ["Non-Vegetarian", "Vegetarian", "Vegan", "South Indian Traditional Feast"], key=f"fp_{ev['id']}")

                    c5, c6 = st.columns(2)
                    with c5:
                        addr = st.text_area("Residential Address (Tamil Nadu) *", key=f"addr_{ev['id']}", placeholder="e.g. 104 ECR Main Road, Adyar, Chennai...")
                    with c6:
                        emg = st.text_input("Emergency Contact Phone *", key=f"emg_{ev['id']}", placeholder="+91 98765-00000")
                        
                    p_file = st.file_uploader("Upload Profile Photo / Verification Image", type=["jpg", "jpeg", "png"], key=f"pf_{ev['id']}")
                    trms = st.checkbox("I agree to the Terms and Conditions", key=f"tr_{ev['id']}")
                    
                    sub = st.form_submit_button(f"Confirm & Generate Pass for {ev['event_name']}")
                    
                if sub:
                    if not fn or not em or not ph or not clg or not trms:
                        st.error("Please fill in all required fields (*) and agree to the Terms & Conditions.")
                    else:
                        conn_sub = get_db_connection()
                        chk = conn_sub.execute("SELECT id FROM participants WHERE email = ? AND event_id = ?", (em, ev['id'])).fetchone()
                        
                        if chk:
                            st.error(f"You have already registered for this event with email: {em}")
                            conn_sub.close()
                        else:
                            r_id = generate_reg_id()
                            p_name = "default_user.png"
                            if p_file:
                                p_name = f"user_{int(datetime.datetime.now().timestamp())}.png"
                                os.makedirs("uploads", exist_ok=True)
                                with open(os.path.join("uploads", p_name), "wb") as f:
                                    f.write(p_file.getbuffer())
                                    
                            cursor = conn_sub.cursor()
                            cursor.execute("""
                                INSERT INTO participants (registration_id, fullname, email, phone, dob, gender, college, department, year, event_id, food_preference, address, emergency_contact, photo)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                            """, (r_id, fn, em, ph, str(db), gn, clg, dpt, yr, ev['id'], fp, addr, emg, p_name))
                            
                            cursor.execute("UPDATE events SET available_seats = available_seats - 1 WHERE id = ?", (ev['id'],))
                            conn_sub.commit()
                            conn_sub.close()
                            
                            st.success(f"🎉 Booking Confirmed for {ev['event_name']}!")
                            st.info(f"Your Registration Pass ID is **{r_id}**. Save this ID for entry verification.")
                            st.balloons()

# PAGE 4: REGISTER DELEGATE / BOOKING PASS (GLOBAL FORM)
elif nav_choice == "📝 Register Delegate / Booking Pass":
    st.markdown("<h1 class='gold-gradient-text'>Event & Function Registration Form</h1>", unsafe_allow_html=True)
    
    conn = get_db_connection()
    events = conn.execute("SELECT id, event_name, category, fee, available_seats FROM events WHERE available_seats > 0").fetchall()
    conn.close()
    
    if not events:
        st.warning("No active events available currently.")
    else:
        event_dict = {f"{e['event_name']} (₹{e['fee']:,.2f}) - Category: {e['category']}": e for e in events}
        
        selected_event_str = st.selectbox("Select Event / Function *", list(event_dict.keys()))
        selected_ev_data = event_dict[selected_event_str]
        selected_event_id = selected_ev_data['id']
        selected_category = selected_ev_data['category']
        
        is_family_event = selected_category in ["Marriage & Reception", "Birthday & Family Parties", "Cultural & Community Fest"]
        
        if is_family_event:
            st.info("💍 **Family & Community Function Form**: Custom form for Marriage, Birthday, and Cultural Fest Guests.")
        else:
            st.info("🎓 **Student & Academic Form**: Custom form for Academic Symposiums, Coding Workshops, and Expos.")
            
        with st.form("registration_form"):
            st.markdown("<h3 style='color:#60a5fa; margin-top:15px;'>👤 Primary Contact Information</h3>", unsafe_allow_html=True)
            col1, col2 = st.columns(2)
            with col1:
                fullname = st.text_input("Full Name *", placeholder="e.g. Karthik Subramanian")
                email = st.text_input("Email Address *", placeholder="karthik@example.com")
                phone = st.text_input("Phone Number *", placeholder="+91 98765-43210")
            with col2:
                dob = st.date_input("Date of Birth", datetime.date(2000, 1, 1))
                gender = st.selectbox("Gender *", ["Male", "Female", "Other"])
                
            if is_family_event:
                st.markdown("<h3 style='color:#60a5fa; margin-top:20px;'>💍 Family & Guest Booking Details</h3>", unsafe_allow_html=True)
                col3, col4 = st.columns(2)
                with col3:
                    guest_count = st.number_input("Attending Family / Guest Count (Up to 15,000) *", min_value=1, max_value=15000, value=2)
                    college = st.text_input("Family Name / Family Relation *", placeholder="e.g. Subramanian Family / Groom Guest")
                with col4:
                    department = "Family / Community Member"
                    year = "Guest Delegate"
                    food_preference = st.selectbox("Food Preference *", ["South Indian Traditional Feast", "Non-Vegetarian", "Vegetarian", "Vegan"])
            else:
                st.markdown("<h3 style='color:#60a5fa; margin-top:20px;'>🎓 Student & Academic Details</h3>", unsafe_allow_html=True)
                col3, col4 = st.columns(2)
                with col3:
                    college = st.text_input("College / School Name *", placeholder="e.g. Anna University, Chennai")
                    department = st.text_input("Department / Branch *", placeholder="e.g. Computer Science Engineering")
                with col4:
                    year = st.selectbox("Year of Study / Role *", ["1st Year", "2nd Year", "3rd Year", "Final Year", "Research Scholar", "Faculty / Alumni"])
                    food_preference = st.selectbox("Food Preference *", ["Non-Vegetarian", "Vegetarian", "Vegan", "South Indian Traditional Feast"])

            st.markdown("<h3 style='color:#60a5fa; margin-top:20px;'>⚙️ Address & Emergency Contact</h3>", unsafe_allow_html=True)
            col5, col6 = st.columns(2)
            with col5:
                address = st.text_area("Residential Address (Tamil Nadu) *", placeholder="e.g. 104 ECR Main Road, Adyar, Chennai...")
            with col6:
                emergency_contact = st.text_input("Emergency Contact Phone *", placeholder="+91 98765-00000")
                
            st.markdown("<h3 style='color:#60a5fa; margin-top:25px;'>📸 Upload Profile Photo / Verification Image</h3>", unsafe_allow_html=True)
            st.info("💡 **Clean Blue Photo Uploader**: Upload photo for your digital QR entry pass.")
            
            photo_file = st.file_uploader("Choose / Drag & Drop Photo File", type=["jpg", "jpeg", "png"])
            
            st.markdown("<br>", unsafe_allow_html=True)
            terms = st.checkbox("I agree to the Terms and Conditions of Royal Event Platform")
            
            submit_btn = st.form_submit_button("Submit & Generate VIP Pass")
            
        if submit_btn:
            if not fullname or not email or not phone or not college or not terms:
                st.error("Please fill in all required fields (*) and accept the Terms & Conditions.")
            else:
                conn = get_db_connection()
                chk = conn.execute("SELECT id FROM participants WHERE email = ? AND event_id = ?", (email, selected_event_id)).fetchone()
                
                if chk:
                    st.error(f"You have already registered for this event with email: {email}")
                    conn.close()
                else:
                    reg_id = generate_reg_id()
                    photo_name = "default_user.png"
                    
                    if photo_file:
                        photo_name = f"user_{int(datetime.datetime.now().timestamp())}.png"
                        upload_dir = "uploads"
                        os.makedirs(upload_dir, exist_ok=True)
                        with open(os.path.join(upload_dir, photo_name), "wb") as f:
                            f.write(photo_file.getbuffer())
                            
                    cursor = conn.cursor()
                    cursor.execute("""
                        INSERT INTO participants (registration_id, fullname, email, phone, dob, gender, college, department, year, event_id, food_preference, address, emergency_contact, photo)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    """, (reg_id, fullname, email, phone, str(dob), gender, college, department, year, selected_event_id, food_preference, address, emergency_contact, photo_name))
                    
                    cursor.execute("UPDATE events SET available_seats = available_seats - 1 WHERE id = ?", (selected_event_id,))
                    conn.commit()
                    conn.close()
                    
                    st.success("🎉 Registration Completed Successfully!")
                    st.info(f"Your Registration ID is **{reg_id}**. Save this ID to view your pass.")
                    st.balloons()

# PAGE 5: PASS LOOKUP & QR TICKET
elif nav_choice == "🔍 Pass Lookup":
    st.markdown("<h1 class='gold-gradient-text'>Pass Lookup & Digital Ticket</h1>", unsafe_allow_html=True)
    
    lookup_id = st.text_input("Enter your Registration ID", placeholder="e.g. REG-2026-8812A")
    
    if lookup_id:
        conn = get_db_connection()
        participant = conn.execute("""
            SELECT p.*, e.event_name, e.event_date, e.event_time, e.venue, e.fee
            FROM participants p JOIN events e ON p.event_id = e.id
            WHERE p.registration_id = ?
        """, (lookup_id.strip(),)).fetchone()
        conn.close()
        
        if participant:
            st.markdown(f"""
            <div class="ticket-container">
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #3b82f6; padding-bottom:15px; margin-bottom:20px;">
                    <div>
                        <h2 style="color:#fff; margin:0;">👑 ROYAL EVENT PASS</h2>
                        <span style="color:#60a5fa; font-size:0.95rem; font-weight:700;">OFFICIAL TAMIL NADU ENTRY PASS</span>
                    </div>
                    <div style="background:#2563eb; color:#ffffff; font-weight:800; padding:8px 22px; border-radius:20px;">VERIFIED PASS</div>
                </div>
                <div style="margin-bottom:20px;">
                    <span style="color:#94a3b8; font-size:0.9rem; font-weight:600;">REGISTRATION PASS ID:</span>
                    <h2 style="color:#60a5fa; margin:0; font-size:2.4rem;">{participant['registration_id']}</h2>
                </div>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; color:#f8fafc; font-size:1.05rem;">
                    <div><b>Delegate Name:</b> {participant['fullname']}</div>
                    <div><b>Email:</b> {participant['email']}</div>
                    <div><b>Event Name:</b> {participant['event_name']}</div>
                    <div><b>Date & Time:</b> {participant['event_date']} @ {participant['event_time']}</div>
                    <div><b>Venue Location:</b> {participant['venue']}</div>
                    <div><b>Pass Fee:</b> ₹{participant['fee']:,.2f}</div>
                    <div><b>Food Preference:</b> {participant['food_preference']}</div>
                    <div><b>Institution / Org / Family:</b> {participant['college']}</div>
                </div>
            </div>
            """, unsafe_allow_html=True)
        else:
            st.error("No participant record found with that Registration ID.")

# PAGE 6: CONTACT HQ
elif nav_choice == "✉️ Contact HQ":
    st.markdown("<h1 class='gold-gradient-text'>Contact Event Support</h1>", unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    with col1:
        st.markdown("""
        <div class="royal-glass-card">
            <h3 style="color:#fff;">Tamil Nadu Headquarters</h3>
            <p style="color:#f8fafc;">📍 <b>Chennai Address:</b> Royal Event Towers, 100 ECR Main Road, Adyar, Chennai - 600020</p>
            <p style="color:#f8fafc;">📞 <b>Phone:</b> +91 (44) 555-ROYAL / +91 98765-43210</p>
            <p style="color:#f8fafc;">✉️ <b>Email:</b> support@royalevent.in</p>
        </div>
        """, unsafe_allow_html=True)
    with col2:
        with st.form("contact_form"):
            c_name = st.text_input("Your Name")
            c_email = st.text_input("Email Address")
            c_msg = st.text_area("Message")
            if st.form_submit_button("Send Inquiry"):
                st.success("Your message has been sent to our Tamil Nadu support team!")

# PAGE 7: ADMIN PORTAL (SECURE LOGIN WITH USERNAME: TVKSN & PASSWORD: Tvk@2006)
elif nav_choice == "🔐 Admin Portal":
    st.markdown("<h1 class='gold-gradient-text'>Administrator Control Center</h1>", unsafe_allow_html=True)
    
    if not st.session_state['admin_logged_in']:
        with st.form("login_form"):
            u = st.text_input("Username", value="", placeholder="Enter Administrator Username")
            p = st.text_input("Password", type="password", value="", placeholder="Enter Password")
            if st.form_submit_button("Login to Dashboard"):
                if u == "TVKSN" and p == "Tvk@2006":
                    st.session_state['admin_logged_in'] = True
                    st.rerun()
                else:
                    st.error("Invalid Administrator Credentials. Please check your Username and Password.")
    else:
        st.sidebar.success("Logged in as Administrator (TVKSN)")
        if st.sidebar.button("Logout"):
            st.session_state['admin_logged_in'] = False
            st.rerun()
            
        admin_tab1, admin_tab2, admin_tab3 = st.tabs(["📊 Dashboard & Stats", "➕ Add/Edit Event", "👥 View & Export Participants"])
        
        # TAB 1: DASHBOARD
        with admin_tab1:
            conn = get_db_connection()
            tot_events = conn.execute("SELECT COUNT(*) FROM events").fetchone()[0]
            tot_parts = conn.execute("SELECT COUNT(*) FROM participants").fetchone()[0]
            tot_rev = conn.execute("SELECT SUM(e.fee) FROM participants p JOIN events e ON p.event_id = e.id").fetchone()[0] or 0.0
            conn.close()
            
            c1, c2, c3 = st.columns(3)
            c1.metric("Total Events", tot_events)
            c2.metric("Total Registrations", tot_parts)
            c3.metric("Revenue Value", f"₹{tot_rev:,.2f}")
            
            st.subheader("Recent Registrations")
            conn = get_db_connection()
            df_recent = pd.read_sql_query("""
                SELECT p.registration_id, p.fullname, p.email, e.event_name, p.registration_date 
                FROM participants p JOIN events e ON p.event_id = e.id ORDER BY p.registration_date DESC LIMIT 5
            """, conn)
            conn.close()
            st.dataframe(df_recent, use_container_width=True)
            
        # TAB 2: ADD EVENT
        with admin_tab2:
            st.subheader("Create New Function / Event")
            with st.form("add_event_form"):
                e_name = st.text_input("Event Name")
                e_cat = st.selectbox("Category", ["Marriage & Reception", "Birthday & Family Parties", "Academic & Symposium", "Cultural & Community Fest", "Workshops & Training", "Exhibition & Expos"])
                e_desc = st.text_area("Description")
                col_d, col_t, col_s = st.columns(3)
                with col_d:
                    e_date = st.date_input("Event Date", datetime.date(2026, 9, 15))
                with col_t:
                    e_time = st.time_input("Event Time", datetime.time(9, 0))
                with col_s:
                    e_seats = st.number_input("Available Seats", min_value=1, value=100)
                e_venue = st.text_input("Venue Location (Tamil Nadu)")
                e_fee = st.number_input("Registration Fee (₹)", min_value=20000.0, max_value=100000.0, value=50000.0)
                
                if st.form_submit_button("Publish Event"):
                    if e_name and e_venue:
                        conn = get_db_connection()
                        conn.execute("""
                            INSERT INTO events (event_name, category, description, event_date, event_time, venue, fee, available_seats)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        """, (e_name, e_cat, e_desc, str(e_date), str(e_time), e_venue, e_fee, e_seats))
                        conn.commit()
                        conn.close()
                        st.success("New event published successfully!")
                    else:
                        st.error("Event name and venue are required.")
                        
        # TAB 3: PARTICIPANTS & CSV EXPORT
        with admin_tab3:
            st.subheader("Participant Registry & Export")
            conn = get_db_connection()
            df_parts = pd.read_sql_query("""
                SELECT p.registration_id, p.fullname, p.email, p.phone, p.college, p.department, e.event_name, p.registration_date
                FROM participants p JOIN events e ON p.event_id = e.id ORDER BY p.registration_date DESC
            """, conn)
            conn.close()
            
            st.dataframe(df_parts, use_container_width=True)
            
            # Export CSV Button
            csv_data = df_parts.to_csv(index=False).encode('utf-8')
            st.download_button(
                label="📥 Export Participants to CSV",
                data=csv_data,
                file_name=f"RoyalEvent_Participants_{datetime.date.today()}.csv",
                mime="text/csv"
            )
