<!-- resources/views/home.blade.php -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Travel Booking Dashboard</title>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root{
      --bg:#0b0b0b;
      --panel:#111;
      --accent:#FFB84D; /* golden orange */
      --muted:#bfbfbf;
      --glass: rgba(255,255,255,0.03);
      --radius:12px;
      --shadow: 0 6px 18px rgba(0,0,0,0.6);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    html,body{height:100%;background:var(--bg);color:#111010;margin:0}
    a{color:inherit;text-decoration:none}
    .app{
      display:grid;
      grid-template-columns:260px 1fr;
      min-height:100vh;
      gap:24px;
    }

    /* SIDEBAR */
    .sidebar{
      background:linear-gradient(180deg, rgb(15, 15, 15), rgb(15, 15, 15));
      padding:20px;
      box-shadow:var(--shadow);
      border-radius:var(--radius);
      margin:20px;
      display:flex;
      flex-direction:column;
      gap:12px;
      position:sticky;
      top:20px;
      height:calc(100vh - 40px);
    }
    .brand{
      display:flex;align-items:center;gap:10px;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,0.03);
    }
    .logo{
      width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#ff7b00);display:flex;align-items:center;justify-content:center;font-weight:700;color:#000;
      box-shadow:0 4px 10px rgba(0,0,0,0.6);
    }
    .brand h1{font-size:16px;margin:0}
    .nav{
      margin-top:14px;display:flex;flex-direction:column;gap:6px;
    }
    .nav button{
      display:flex;align-items:center;gap:12px;padding:12px;border-radius:8px;background:transparent;border:0;color:var(--muted);cursor:pointer;font-size:14px;
    }
    .nav button.active, .nav button:hover{background:rgba(255,184,77,0.08);color:var(--accent)}
    .nav .section-title{color:rgba(255,255,255,0.25);font-size:12px;padding:8px 6px}

    /* MAIN */
    .main{
      padding:20px;margin:20px;border-radius:var(--radius);background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      box-shadow:var(--shadow);display:flex;flex-direction:column;gap:18px;
    }

    /* header */
    .header{
      display:flex;justify-content:space-between;align-items:center;gap:12px;
    }
    .header-left{display:flex;align-items:center;gap:14px}
    .search input{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:8px 12px;border-radius:10px;color:#fff}
    .metrics{display:flex;gap:12px;align-items:center}
    .metric{background:var(--glass);padding:10px;border-radius:10px;min-width:120px;text-align:center}
    .metric h3{margin:0;font-size:12px;color:var(--muted)}
    .metric p{margin:6px 0 0;font-weight:700;color:var(--accent)}

    /* content sections */
    .grid{
      display:grid;grid-template-columns:repeat(3,1fr);gap:12px;
    }
    .card{
      background:linear-gradient(180deg, rgba(228, 223, 223, 0.015), rgba(255,255,255,0.01));
      padding:14px;border-radius:12px;box-shadow:0 6px 24px rgba(0,0,0,0.65);
    }
    .card h2{font-size:14px;margin:0 0 8px;color:var(--muted)}
    .small{font-size:13px;color:var(--muted)}

    /* forms & tables */
    form{display:flex;flex-direction:column;gap:10px}
    label{font-size:13px;color:var(--muted)}
    input,select,textarea{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:8px;border-radius:8px;color:#fff}
    .row{display:flex;gap:10px}
    .row .col{flex:1}

    table{width:100%;border-collapse:collapse;font-size:13px}
    th,td{padding:8px;border-bottom:1px dashed rgba(255,255,255,0.03);text-align:left}
    th{color:var(--muted);font-weight:600}
    .btn{background:var(--accent);border:0;padding:8px 12px;border-radius:8px;color:#000;font-weight:700;cursor:pointer}
    .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(255,184,77,0.08)}
    .pill{padding:6px 8px;border-radius:999px;font-weight:700;font-size:12px}

    .status-pending{background:rgba(255,184,77,0.12);color:var(--accent)}
    .status-confirmed{background:rgba(46,204,113,0.12);color:#2ecc71}
    .status-cancelled{background:rgba(255,99,71,0.08);color:#ff6347}

    /* footer */
    footer{padding:12px 20px;border-radius:0 0 var(--radius) var(--radius);background:linear-gradient(0deg, rgba(255,255,255,0.01), rgba(255,255,255,0.02));display:flex;justify-content:space-between;align-items:center;color:var(--muted)}

    /* pages hide/show */
    .page{display:none}
    .page.active{display:block}

    /* responsive */
    @media (max-width:1000px){
      .app{grid-template-columns:1fr}
      .sidebar{height:auto;position:relative;margin:12px}
      .main{margin:12px}
      .grid{grid-template-columns:repeat(1,1fr)}
    }
  </style>
</head>
<body>
  <div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar" aria-label="sidebar">
      <div class="brand">
        <div class="logo">TB</div>
        <div>
          <h1>TravelBoard</h1>
          <div class="small">Admin Dashboard</div>
        </div>
      </div>

      <div class="nav" role="navigation">
        <div class="section-title">MAIN</div>
        <button class="nav-btn active" data-page="dashboard">Dashboard</button>
        <button class="nav-btn" data-page="hotel">Hotels</button>
        <button class="nav-btn" data-page="flight">Flights</button>
        <button class="nav-btn" data-page="tour">Tours</button>

        <div class="section-title">MANAGE</div>
        <button class="nav-btn" data-page="bookings">Bookings</button>
        <button class="nav-btn" data-page="customers">Customers</button>
        <button class="nav-btn" data-page="analytics">Analytics</button>
        <button class="nav-btn" data-page="calendar">Calendar</button>
      </div>

      <div style="margin-top:auto">
        <div class="small" style="padding:6px 0">Logged in as <strong>Admin</strong></div>
        <div style="display:flex;gap:8px">
          <button id="exportBtn" class="btn ghost">Export JSON</button>
          <button id="resetBtn" class="btn">Reset</button>
        </div>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="main" role="main">
      <!-- HEADER -->
      <div class="header">
        <div class="header-left">
          <div style="font-size:20px;font-weight:700;color:var(--accent)">Travel Booking Dashboard</div>
          <div class="search"><input id="globalSearch" placeholder="Search bookings, customers..." /></div>
        </div>

        <div class="metrics">
          <div class="metric">
            <h3>Total Bookings</h3>
            <p id="totalBookings">0</p>
          </div>
          <div class="metric">
            <h3>Revenue</h3>
            <p id="totalRevenue">₱0</p>
          </div>
          <div class="metric">
            <h3>Occupancy</h3>
            <p id="occupancyPct">0%</p>
          </div>
        </div>
      </div>

      <!-- PAGES -->
      <!-- Dashboard -->
      <section id="dashboard" class="page active">
        <div class="grid">
          <div class="card">
            <h2>Quick Add Booking</h2>
            <small class="small">Add a hotel, flight or tour booking quickly</small>
            <form id="quickAddForm">
              <div class="row">
                <div class="col">
                  <label>Type</label>
                  <select id="q_type">
                    <option value="hotel">Hotel</option>
                    <option value="flight">Flight</option>
                    <option value="tour">Tour</option>
                  </select>
                </div>
                <div class="col">
                  <label>Customer Name</label>
                  <input id="q_customer" placeholder="Customer full name" required/>
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <label>Start Date</label>
                  <input id="q_start" type="date" required />
                </div>
                <div class="col">
                  <label>End Date</label>
                  <input id="q_end" type="date" required />
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <label>Price (₱)</label>
                  <input id="q_price" type="number" min="0" value="0"/>
                </div>
                <div class="col">
                  <label>Status</label>
                  <select id="q_status">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </div>
              </div>

              <div style="display:flex;gap:8px;justify-content:flex-end">
                <button type="submit" class="btn">Add Booking</button>
                <button type="button" id="clearQuick" class="btn ghost">Clear</button>
              </div>
            </form>
          </div>

          <div class="card">
            <h2>Summary</h2>
            <small class="small">Overview of today's metrics</small>
            <div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:10px">
              <div style="padding:10px;border-radius:10px;background:var(--glass)">
                <div class="small">Hotels</div><div id="hotelCount" style="font-weight:700;font-size:18px">0</div>
              </div>
              <div style="padding:10px;border-radius:10px;background:var(--glass)">
                <div class="small">Flights</div><div id="flightCount" style="font-weight:700;font-size:18px">0</div>
              </div>
              <div style="padding:10px;border-radius:10px;background:var(--glass)">
                <div class="small">Tours</div><div id="tourCount" style="font-weight:700;font-size:18px">0</div>
              </div>
              <div style="padding:10px;border-radius:10px;background:var(--glass)">
                <div class="small">Customers</div><div id="custCount" style="font-weight:700;font-size:18px">0</div>
              </div>
            </div>
          </div>

          <div class="card">
            <h2>Top Revenue Items</h2>
            <small class="small">Highest value bookings</small>
            <div id="topRevenueList" style="margin-top:8px"></div>
          </div>
        </div>

        <div class="card" style="margin-top:12px">
          <h2>Recent Bookings</h2>
          <table id="recentTable">
            <thead><tr><th>#</th><th>Type</th><th>Customer</th><th>Dates</th><th>Price</th><th>Status</th></tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </section>

      <!-- Hotels -->
      <section id="hotel" class="page">
        <div class="grid">
          <div class="card">
            <h2>Manage Hotel Bookings</h2>
            <form id="hotelForm">
              <label>Customer</label>
              <input id="hotel_customer" placeholder="Full name" required />
              <div class="row">
                <div class="col">
                  <label>Check-in</label>
                  <input id="hotel_start" type="date" required />
                </div>
                <div class="col">
                  <label>Check-out</label>
                  <input id="hotel_end" type="date" required />
                </div>
              </div>
              <label>Room / Hotel Name</label>
              <input id="hotel_name" placeholder="Hotel or room" />
              <label>Price (₱)</label>
              <input id="hotel_price" type="number" value="0" />
              <label>Status</label>
              <select id="hotel_status"><option value="pending">Pending</option><option value="confirmed">Confirmed</option><option value="cancelled">Cancelled</option></select>
              <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
                <button class="btn" type="submit">Add Hotel Booking</button>
              </div>
            </form>
          </div>

          <div class="card">
            <h2>Hotel Bookings</h2>
            <table id="hotelTable">
              <thead><tr><th>#</th><th>Customer</th><th>Hotel</th><th>Dates</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="card">
            <h2>Occupancy Snapshot</h2>
            <canvas id="occupancyChart" height="160"></canvas>
            <div class="small" style="margin-top:8px">Occupancy shows booking counts per day for the selected month in Calendar.</div>
          </div>
        </div>
      </section>

      <!-- Flights -->
      <section id="flight" class="page">
        <div class="grid">
          <div class="card">
            <h2>Manage Flight Bookings</h2>
            <form id="flightForm">
              <label>Customer</label><input id="flight_customer" required />
              <div class="row">
                <div class="col"><label>Departure</label><input id="flight_start" type="date" required /></div>
                <div class="col"><label>Return</label><input id="flight_end" type="date" /></div>
              </div>
              <label>Flight / Route</label><input id="flight_route" />
              <label>Price (₱)</label><input id="flight_price" type="number" value="0" />
              <label>Status</label><select id="flight_status"><option value="pending">Pending</option><option value="confirmed">Confirmed</option><option value="cancelled">Cancelled</option></select>

              <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
                <button class="btn" type="submit">Add Flight Booking</button>
              </div>
            </form>
          </div>

          <div class="card">
            <h2>Flight Bookings</h2>
            <table id="flightTable">
              <thead><tr><th>#</th><th>Customer</th><th>Route</th><th>Dates</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="card">
            <h2>Popular Routes</h2>
            <div id="popularRoutes" style="min-height:150px"></div>
          </div>
        </div>
      </section>

      <!-- Tours -->
      <section id="tour" class="page">
        <div class="grid">
          <div class="card">
            <h2>Manage Tours</h2>
            <form id="tourForm">
              <label>Customer</label><input id="tour_customer" required />
              <label>Tour</label><input id="tour_name" />
              <div class="row">
                <div class="col"><label>Start</label><input id="tour_start" type="date" /></div>
                <div class="col"><label>End</label><input id="tour_end" type="date" /></div>
              </div>
              <label>Price (₱)</label><input id="tour_price" type="number" value="0" />
              <label>Status</label><select id="tour_status"><option value="pending">Pending</option><option value="confirmed">Confirmed</option><option value="cancelled">Cancelled</option></select>

              <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
                <button class="btn" type="submit">Add Tour Booking</button>
              </div>
            </form>
          </div>

          <div class="card">
            <h2>Tours</h2>
            <table id="tourTable">
              <thead><tr><th>#</th><th>Customer</th><th>Tour</th><th>Dates</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="card">
            <h2>Tour Insights</h2>
            <div id="tourInsights" style="min-height:150px"></div>
          </div>
        </div>
      </section>

      <!-- Bookings -->
      <section id="bookings" class="page">
        <div class="card">
          <h2>All Bookings</h2>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
            <div><label>Filter by type</label>
              <select id="filterType"><option value="all">All</option><option value="hotel">Hotel</option><option value="flight">Flight</option><option value="tour">Tour</option></select>
            </div>
            <div><label>Filter by status</label>
              <select id="filterStatus"><option value="all">All</option><option value="pending">Pending</option><option value="confirmed">Confirmed</option><option value="cancelled">Cancelled</option></select>
            </div>
          </div>
          <table id="allBookingsTable">
            <thead><tr><th>#</th><th>Type</th><th>Customer</th><th>Dates</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </section>

      <!-- Customers -->
      <section id="customers" class="page">
        <div class="grid">
          <div class="card">
            <h2>Customers</h2>
            <form id="customerForm">
              <label>Full Name</label><input id="cust_name" required />
              <div class="row">
                <div class="col"><label>Email</label><input id="cust_email" type="email" /></div>
                <div class="col"><label>Phone</label><input id="cust_phone" /></div>
              </div>
              <label>Notes</label><textarea id="cust_notes" rows="3"></textarea>
              <div style="display:flex;justify-content:flex-end;gap:8px">
                <button class="btn" type="submit">Add Customer</button>
              </div>
            </form>
          </div>

          <div class="card">
            <h2>Customer List</h2>
            <table id="customerTable">
              <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="card">
            <h2>Quick Lookup</h2>
            <input id="custLookup" placeholder="Search customer by name" />
            <div id="custLookupResults" style="margin-top:8px"></div>
          </div>
        </div>
      </section>

      <!-- Analytics -->
      <section id="analytics" class="page">
        <div class="grid">
          <div class="card">
            <h2>Bookings Trend</h2>
            <canvas id="bookingsTrend" height="180"></canvas>
          </div>
          <div class="card">
            <h2>Revenue by Type</h2>
            <canvas id="revenueByType" height="180"></canvas>
          </div>
          <div class="card">
            <h2>Booking Status</h2>
            <canvas id="statusChart" height="180"></canvas>
          </div>
        </div>
      </section>

      <!-- Calendar -->
      <section id="calendar" class="page">
        <div class="grid">
          <div class="card">
            <h2>Calendar Occupancy</h2>
            <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px">
              <button id="prevMonth" class="btn ghost">Prev</button>
              <div id="monthLabel" style="font-weight:700"></div>
              <button id="nextMonth" class="btn ghost">Next</button>
            </div>
            <div id="calendarGrid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px"></div>
          </div>

          <div class="card">
            <h2>Selected Day Bookings</h2>
            <div id="selectedDay" class="small">Select a date to view bookings</div>
            <table id="dayBookings">
              <thead><tr><th>#</th><th>Type</th><th>Customer</th><th>Price</th><th>Status</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="card">
            <h2>Daily Occupancy Chart</h2>
            <canvas id="dailyOccupancy" height="200"></canvas>
          </div>
        </div>
      </section>

      
    </main>
  </div>

  <script>
    /******************************************************************
     * Single-file Travel Booking Dashboard Script
     * - Uses localStorage to persist data
     * - Provides in-page navigation (no serverside)
     * - Chart.js used for charts (CDN)
     ******************************************************************/

    // Utilities
    const $ = (s, el=document) => el.querySelector(s);
    const $$ = (s, el=document) => [...el.querySelectorAll(s)];

    // Data model in localStorage
    const STORAGE_KEY = 'travelboard_data_v1';

    // Initial data shape
    const defaultData = {
      customers: [],
      bookings: [] // each: {id, type, customerId, customerName, start, end, title, price, status, createdAt}
    };

    // State
    let state = loadState();
    let activePage = 'dashboard';
    let occupancyChartInstance = null;
    let bookingsTrendInstance = null;
    let revenueByTypeInstance = null;
    let statusChartInstance = null;
    let dailyOccupancyInstance = null;
    let currentMonth = new Date(); // used by calendar
    const monthNames = ["January","February","March","April","May","June","July","August","September","October","November","December"];

    // Load or init
    function loadState(){
      try{
        const raw = localStorage.getItem(STORAGE_KEY);
        if(raw) return JSON.parse(raw);
      }catch(e){ console.error(e); }
      localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultData));
      return JSON.parse(JSON.stringify(defaultData));
    }

    function saveState(){
      localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
      refreshAll();
    }

    // ID helpers
    function uid(prefix='id'){ return prefix + '_' + Math.random().toString(36).substr(2,9); }
    function formatMoney(n){ return '₱' + Number(n||0).toLocaleString(); }

    // NAVIGATION
    function goTo(page){
      activePage = page;
      $$('.nav-btn').forEach(b => b.classList.toggle('active', b.dataset.page===page));
      $$('.page').forEach(p => p.classList.toggle('active', p.id===page));
      // refresh charts when visiting analytics or calendar or sections
      if(page==='analytics') renderAnalyticsCharts();
      if(page==='calendar') { renderCalendar(); renderDailyOccupancyChart(); }
    }

    $$('.nav-btn').forEach(b => b.addEventListener('click', () => goTo(b.dataset.page)));

    // RESET / EXPORT
    $('#resetBtn').addEventListener('click', () => {
      if(!confirm('Reset all data? This will clear local bookings and customers.')) return;
      state = JSON.parse(JSON.stringify(defaultData));
      saveState();
    });
    $('#exportBtn').addEventListener('click', () => {
      const dataStr = JSON.stringify(state, null, 2);
      const blob = new Blob([dataStr], {type:'application/json'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url; a.download = 'travelboard-export.json';
      document.body.appendChild(a); a.click(); a.remove();
      URL.revokeObjectURL(url);
    });

    // GLOBAL SEARCH
    $('#globalSearch').addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      if(!q) { refreshAll(); return; }
      // filter recent bookings table
      const rows = state.bookings.filter(b => (b.customerName||'').toLowerCase().includes(q) || (b.title||'').toLowerCase().includes(q) || b.type.toLowerCase().includes(q));
      renderRecent(rows);
    });

    /*********************
     * Forms - Quick Add
     *********************/
    $('#quickAddForm').addEventListener('submit', (ev)=>{
      ev.preventDefault();
      const type = $('#q_type').value;
      const customerName = $('#q_customer').value.trim();
      // create or find customer
      let cust = state.customers.find(c => c.name.toLowerCase() === customerName.toLowerCase());
      if(!cust){
        cust = { id: uid('cust'), name: customerName, email:'', phone:'', notes:'' };
        state.customers.push(cust);
      }
      const booking = {
        id: uid('bk'),
        type,
        customerId: cust.id,
        customerName: cust.name,
        start: $('#q_start').value,
        end: $('#q_end').value,
        title: type==='hotel' ? ('Hotel stay') : type==='flight' ? 'Flight' : 'Tour',
        price: Number($('#q_price').value)||0,
        status: $('#q_status').value,
        createdAt: new Date().toISOString()
      };
      state.bookings.push(booking);
      saveState();
      $('#quickAddForm').reset();
      alert('Booking added');
      goTo('dashboard');
    });

    $('#clearQuick').addEventListener('click', ()=>$('#quickAddForm').reset());

    /*********************
     * Forms - Hotel
     *********************/
    $('#hotelForm').addEventListener('submit', (ev)=>{
      ev.preventDefault();
      const name = $('#hotel_customer').value.trim();
      if(!name) return alert('Fill customer name');
      let cust = state.customers.find(c=> c.name.toLowerCase()===name.toLowerCase());
      if(!cust){cust = {id:uid('cust'), name, email:'', phone:'', notes:''}; state.customers.push(cust);}
      const b = {
        id: uid('bk'),
        type: 'hotel',
        customerId: cust.id,
        customerName: cust.name,
        start: $('#hotel_start').value,
        end: $('#hotel_end').value,
        title: $('#hotel_name').value || 'Hotel stay',
        price: Number($('#hotel_price').value)||0,
        status: $('#hotel_status').value,
        createdAt: new Date().toISOString()
      };
      state.bookings.push(b); saveState(); $('#hotelForm').reset(); goTo('hotel'); alert('Hotel booking added');
    });

    /*********************
     * Flight Form
     *********************/
    $('#flightForm').addEventListener('submit', (ev)=>{
      ev.preventDefault();
      const name = $('#flight_customer').value.trim();
      if(!name) return alert('Fill customer name');
      let cust = state.customers.find(c=> c.name.toLowerCase()===name.toLowerCase());
      if(!cust){cust = {id:uid('cust'), name, email:'', phone:'', notes:''}; state.customers.push(cust);}
      const b = {
        id: uid('bk'),
        type: 'flight',
        customerId: cust.id,
        customerName: cust.name,
        start: $('#flight_start').value,
        end: $('#flight_end').value || $('#flight_start').value,
        title: $('#flight_route').value || 'Flight',
        price: Number($('#flight_price').value) || 0,
        status: $('#flight_status').value,
        createdAt: new Date().toISOString()
      };
      state.bookings.push(b); saveState(); $('#flightForm').reset(); goTo('flight'); alert('Flight booking added');
    });

    /*********************
     * Tour Form
     *********************/
    $('#tourForm').addEventListener('submit',(ev)=>{
      ev.preventDefault();
      const name = $('#tour_customer').value.trim();
      if(!name) return alert('Fill customer name');
      let cust = state.customers.find(c=> c.name.toLowerCase()===name.toLowerCase());
      if(!cust){cust = {id:uid('cust'), name, email:'', phone:'', notes:''}; state.customers.push(cust);}
      const b = {
        id: uid('bk'),
        type: 'tour',
        customerId: cust.id,
        customerName: cust.name,
        start: $('#tour_start').value || new Date().toISOString().slice(0,10),
        end: $('#tour_end').value || $('#tour_start').value || new Date().toISOString().slice(0,10),
        title: $('#tour_name').value || 'Tour',
        price: Number($('#tour_price').value) || 0,
        status: $('#tour_status').value,
        createdAt: new Date().toISOString()
      };
      state.bookings.push(b); saveState(); $('#tourForm').reset(); goTo('tour'); alert('Tour booking added');
    });

    /*********************
     * Customers
     *********************/
    $('#customerForm').addEventListener('submit', (ev)=>{
      ev.preventDefault();
      const name = $('#cust_name').value.trim();
      if(!name) return alert('Name required');
      const email = $('#cust_email').value.trim();
      const phone = $('#cust_phone').value.trim();
      const notes = $('#cust_notes').value.trim();
      // avoid duplicates by email/phone
      if(email && state.customers.some(c => c.email===email)) return alert('Customer with that email exists');
      if(phone && state.customers.some(c => c.phone===phone)) return alert('Customer with that phone exists');
      const c = { id: uid('cust'), name, email, phone, notes };
      state.customers.push(c);
      saveState(); $('#customerForm').reset(); goTo('customers'); alert('Customer added');
    });

    $('#custLookup').addEventListener('input', (e)=>{
      const q = e.target.value.toLowerCase();
      const list = state.customers.filter(c => c.name.toLowerCase().includes(q));
      const el = $('#custLookupResults');
      el.innerHTML = list.length ? list.map((c, i) => `<div style="padding:8px;border-radius:8px;background:rgba(255,255,255,0.01);margin-bottom:6px"><strong>${c.name}</strong><div class="small">${c.email||''} • ${c.phone||''}</div></div>`).join('') : '<div class="small">No results</div>';
    });

    /*********************
     * Booking Table Renderers
     *********************/
    function renderRecent(filtered){
      const arr = (filtered || state.bookings.slice().sort((a,b)=> new Date(b.createdAt)-new Date(a.createdAt))).slice(0,10);
      const tbody = $('#recentTable tbody');
      tbody.innerHTML = arr.map((b, i) => `<tr>
        <td>${i+1}</td>
        <td style="text-transform:capitalize">${b.type}</td>
        <td>${b.customerName}</td>
        <td>${b.start}${b.end? ' → '+b.end: ''}</td>
        <td>${formatMoney(b.price)}</td>
        <td><span class="pill ${b.status==='pending'?'status-pending':b.status==='confirmed'?'status-confirmed':'status-cancelled'}">${b.status}</span></td>
      </tr>`).join('');
    }

    function renderAllBookings(){
      const tb = $('#allBookingsTable tbody');
      const filterType = $('#filterType')?.value || 'all';
      const filterStatus = $('#filterStatus')?.value || 'all';
      const arr = state.bookings.filter(b => (filterType==='all' || b.type===filterType) && (filterStatus==='all' || b.status===filterStatus));
      tb.innerHTML = arr.map((b,i) => `<tr>
        <td>${i+1}</td>
        <td style="text-transform:capitalize">${b.type}</td>
        <td>${b.customerName}</td>
        <td>${b.start}${b.end? ' → '+b.end: ''}</td>
        <td>${formatMoney(b.price)}</td>
        <td><select class="statusSelect" data-id="${b.id}">
            <option value="pending" ${b.status==='pending'? 'selected':''}>Pending</option>
            <option value="confirmed" ${b.status==='confirmed'? 'selected':''}>Confirmed</option>
            <option value="cancelled" ${b.status==='cancelled'? 'selected':''}>Cancelled</option>
          </select></td>
        <td><button class="btn ghost delBooking" data-id="${b.id}">Delete</button></td>
      </tr>`).join('');
      // attach listeners
      $$('.statusSelect').forEach(s => s.addEventListener('change', (e)=>{
        const id = e.target.dataset.id;
        const bk = state.bookings.find(x=>x.id===id);
        if(bk){ bk.status = e.target.value; saveState(); }
      }));
      $$('.delBooking').forEach(d => d.addEventListener('click', (e)=>{
        const id = e.target.dataset.id;
        if(!confirm('Delete booking?')) return;
        state.bookings = state.bookings.filter(b=>b.id!==id);
        saveState();
      }));
    }

    $('#filterType')?.addEventListener('change', renderAllBookings);
    $('#filterStatus')?.addEventListener('change', renderAllBookings);

    function renderSectionTables(){
      // hotels
      const hotels = state.bookings.filter(b => b.type==='hotel');
      $('#hotelTable tbody').innerHTML = hotels.map((b,i)=> `<tr>
        <td>${i+1}</td><td>${b.customerName}</td><td>${b.title}</td><td>${b.start}${b.end? ' → '+b.end: ''}</td><td>${formatMoney(b.price)}</td><td><span class="pill ${b.status==='pending'?'status-pending':b.status==='confirmed'?'status-confirmed':'status-cancelled'}">${b.status}</span></td>
        <td><button class="btn ghost delB" data-id="${b.id}">Delete</button></td>
      </tr>`).join('');
      $$('.delB').forEach(d => d.addEventListener('click', e => { if(confirm('Delete booking?')){ state.bookings = state.bookings.filter(b=>b.id!==e.target.dataset.id); saveState(); }}));

      // flights
      const flights = state.bookings.filter(b => b.type==='flight');
      $('#flightTable tbody').innerHTML = flights.map((b,i)=> `<tr>
        <td>${i+1}</td><td>${b.customerName}</td><td>${b.title}</td><td>${b.start}${b.end? ' → '+b.end: ''}</td><td>${formatMoney(b.price)}</td><td><span class="pill ${b.status==='pending'?'status-pending':b.status==='confirmed'?'status-confirmed':'status-cancelled'}">${b.status}</span></td>
        <td><button class="btn ghost delF" data-id="${b.id}">Delete</button></td>
      </tr>`).join('');
      $$('.delF').forEach(d => d.addEventListener('click', e => { if(confirm('Delete booking?')){ state.bookings = state.bookings.filter(b=>b.id!==e.target.dataset.id); saveState(); }}));

      // tours
      const tours = state.bookings.filter(b => b.type==='tour');
      $('#tourTable tbody').innerHTML = tours.map((b,i)=> `<tr>
        <td>${i+1}</td><td>${b.customerName}</td><td>${b.title}</td><td>${b.start}${b.end? ' → '+b.end: ''}</td><td>${formatMoney(b.price)}</td><td><span class="pill ${b.status==='pending'?'status-pending':b.status==='confirmed'?'status-confirmed':'status-cancelled'}">${b.status}</span></td>
        <td><button class="btn ghost delT" data-id="${b.id}">Delete</button></td>
      </tr>`).join('');
      $$('.delT').forEach(d => d.addEventListener('click', e => { if(confirm('Delete booking?')){ state.bookings = state.bookings.filter(b=>b.id!==e.target.dataset.id); saveState(); }}));
    }

    function renderCustomers(){
      $('#customerTable tbody').innerHTML = state.customers.map((c,i)=> `<tr>
        <td>${i+1}</td><td>${c.name}</td><td>${c.email||'-'}</td><td>${c.phone||'-'}</td>
        <td><button class="btn ghost viewCust" data-id="${c.id}">View</button> <button class="btn ghost delCust" data-id="${c.id}">Delete</button></td>
      </tr>`).join('');
      $$('.viewCust').forEach(b => b.addEventListener('click', e => {
        const c = state.customers.find(x=>x.id===e.target.dataset.id);
        if(!c) return;
        alert(`Name: ${c.name}\nEmail: ${c.email}\nPhone: ${c.phone}\nNotes: ${c.notes}`);
      }));
      $$('.delCust').forEach(b => b.addEventListener('click', e => {
        if(!confirm('Delete customer and their bookings?')) return;
        const id = e.target.dataset.id;
        state.customers = state.customers.filter(c=>c.id!==id);
        state.bookings = state.bookings.filter(b=>b.customerId!==id);
        saveState();
      }));
    }

    /*********************
     * Analytics & Charts
     *********************/
    function renderAnalyticsCharts(){
      // bookings trend (monthly counts for past 12 months)
      const today = new Date();
      const labels = [];
      const counts = [];
      for(let i=11;i>=0;i--){
        const d = new Date(today.getFullYear(), today.getMonth()-i, 1);
        const key = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`;
        labels.push(`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`);
        const cnt = state.bookings.filter(b=>{
          const st = b.start ? b.start.slice(0,7) : '';
          return st === key;
        }).length;
        counts.push(cnt);
      }
      if(bookingsTrendInstance) bookingsTrendInstance.destroy();
      bookingsTrendInstance = new Chart($('#bookingsTrend'), {
        type:'line',
        data:{labels, datasets:[{label:'Bookings', data:counts, tension:0.35, fill:true, backgroundColor:'rgba(255,184,77,0.12)', borderColor: getComputedStyle(document.documentElement).getPropertyValue('--accent')||'#FFB84D'}]},
        options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
      });

      // revenue by type
      const types = ['hotel','flight','tour'];
      const revenues = types.map(t => state.bookings.filter(b=>b.type===t).reduce((s,x)=>s+x.price,0));
      if(revenueByTypeInstance) revenueByTypeInstance.destroy();
      revenueByTypeInstance = new Chart($('#revenueByType'), {
        type:'bar',
        data:{labels:types.map(t=>t.charAt(0).toUpperCase()+t.slice(1)), datasets:[{label:'Revenue', data:revenues, borderRadius:6}]},
        options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
      });

      // status pie
      const pending = state.bookings.filter(b=>b.status==='pending').length;
      const confirmed = state.bookings.filter(b=>b.status==='confirmed').length;
      const cancelled = state.bookings.filter(b=>b.status==='cancelled').length;
      if(statusChartInstance) statusChartInstance.destroy();
      statusChartInstance = new Chart($('#statusChart'), {
        type:'pie',
        data:{labels:['Pending','Confirmed','Cancelled'], datasets:[{data:[pending,confirmed,cancelled], backgroundColor:['rgba(255,184,77,0.7)','rgba(46,204,113,0.7)','rgba(255,99,71,0.7)']}]},
        options:{}
      });
    }

    /*********************
     * Occupancy Chart (hotel)
     *********************/
    function renderOccupancyChart(forMonthDate = new Date()){
      // build counts per day for month
      const year = forMonthDate.getFullYear();
      const month = forMonthDate.getMonth();
      const days = new Date(year, month+1, 0).getDate();
      const labels = Array.from({length:days}, (_,i)=> i+1);
      const counts = Array(days).fill(0);
      state.bookings.filter(b=>b.type==='hotel').forEach(b=>{
        if(!b.start) return;
        const s = new Date(b.start);
        const e = b.end ? new Date(b.end) : s;
        // increment counts for overlapping days
        for(let d=new Date(s); d<=e; d.setDate(d.getDate()+1)){
          if(d.getFullYear()===year && d.getMonth()===month){
            counts[d.getDate()-1] += 1;
          }
        }
      });
      if(occupancyChartInstance) occupancyChartInstance.destroy();
      occupancyChartInstance = new Chart($('#occupancyChart'), {
        type:'bar',
        data:{labels, datasets:[{label:'Bookings per day', data:counts, borderRadius:6}]},
        options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
      });
    }

    /*********************
     * Calendar View
     *********************/
    function renderCalendar(){
      const grid = $('#calendarGrid');
      grid.innerHTML = '';
      const year = currentMonth.getFullYear();
      const month = currentMonth.getMonth();
      // first day index
      const first = new Date(year, month, 1);
      const startIndex = first.getDay(); // 0 sun
      const daysInMonth = new Date(year, month+1, 0).getDate();
      // header row for weekdays
      const weekdays = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
      weekdays.forEach(w => {
        const el = document.createElement('div');
        el.style.fontWeight='700'; el.style.padding='6px'; el.style.textAlign='center'; el.style.color='var(--muted)';
        el.textContent = w; grid.appendChild(el);
      });
      // pad
      for(let i=0;i<startIndex;i++){
        const p = document.createElement('div'); p.style.minHeight='80px'; p.style.background='transparent'; grid.appendChild(p);
      }
      // days
      for(let d=1; d<=daysInMonth; d++){
        const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const count = state.bookings.filter(b => {
          // check if dateStr is between start and end
          if(!b.start) return false;
          const s = b.start;
          const e = b.end || b.start;
          return (dateStr >= s && dateStr <= e);
        }).length;
        const card = document.createElement('div');
        card.style.minHeight='80px'; card.style.padding='8px'; card.style.borderRadius='8px'; card.style.background='rgba(255,255,255,0.01)';
        card.style.cursor='pointer';
        card.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center"><div style="font-weight:700">${d}</div><div class="small">${count? ('+'+count):''}</div></div>`;
        card.addEventListener('click', ()=> showDayBookings(dateStr, dateStr));
        grid.appendChild(card);
      }
      $('#monthLabel').textContent = `${monthNames[month]} ${year}`;
      renderOccupancyChart(currentMonth);
    }

    document.getElementById('prevMonth').addEventListener('click', ()=>{ currentMonth = new Date(currentMonth.getFullYear(), currentMonth.getMonth()-1,1); renderCalendar(); renderDailyOccupancyChart(); });
    document.getElementById('nextMonth').addEventListener('click', ()=>{ currentMonth = new Date(currentMonth.getFullYear(), currentMonth.getMonth()+1,1); renderCalendar(); renderDailyOccupancyChart(); });

    function showDayBookings(start, end){
      const rows = state.bookings.filter(b => {
        if(!b.start) return false;
        return (start >= b.start && start <= b.end) || (b.start >= start && b.start <= end) || (b.end >= start && b.end <= end);
      });
      $('#selectedDay').textContent = `Bookings for ${start}`;
      const tbody = $('#dayBookings tbody');
      tbody.innerHTML = rows.map((b,i)=> `<tr><td>${i+1}</td><td>${b.type}</td><td>${b.customerName}</td><td>${formatMoney(b.price)}</td><td><span class="pill ${b.status==='pending'?'status-pending':b.status==='confirmed'?'status-confirmed':'status-cancelled'}">${b.status}</span></td></tr>`).join('');
    }

    function renderDailyOccupancyChart(){
      // show occupancy counts for current month similar to occupancyChart but as line
      const year = currentMonth.getFullYear();
      const month = currentMonth.getMonth();
      const days = new Date(year, month+1, 0).getDate();
      const labels = Array.from({length:days}, (_,i)=> i+1);
      const counts = Array(days).fill(0);
      state.bookings.forEach(b=>{
        if(!b.start) return;
        const s = new Date(b.start);
        const e = b.end ? new Date(b.end) : s;
        for(let d=new Date(s); d<=e; d.setDate(d.getDate()+1)){
          if(d.getFullYear()===year && d.getMonth()===month){
            counts[d.getDate()-1] += 1;
          }
        }
      });
      if(dailyOccupancyInstance) dailyOccupancyInstance.destroy();
      dailyOccupancyInstance = new Chart($('#dailyOccupancy'), {
        type:'line',
        data:{labels, datasets:[{label:'Occupancy', data:counts, tension:0.35, fill:true}]},
        options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
      });
    }

    /*********************
     * Dashboard summary
     *********************/
    function refreshSummary(){
      $('#totalBookings').textContent = state.bookings.length;
      const revenue = state.bookings.reduce((s,b)=> s + (b.status==='cancelled' ? 0 : (Number(b.price)||0)), 0);
      $('#totalRevenue').textContent = formatMoney(revenue);
      // occupancy percent -> take hotel bookings: seats occupied relative to a naive capacity - assume capacity 20
      const hotelBookings = state.bookings.filter(b => b.type==='hotel' && b.status==='confirmed');
      const occ = Math.min(100, Math.round((hotelBookings.length / (20 || 1)) * 100));
      $('#occupancyPct').textContent = occ + '%';

      $('#hotelCount').textContent = state.bookings.filter(b=>b.type==='hotel').length;
      $('#flightCount').textContent = state.bookings.filter(b=>b.type==='flight').length;
      $('#tourCount').textContent = state.bookings.filter(b=>b.type==='tour').length;
      $('#custCount').textContent = state.customers.length;

      // top revenue items
      const top = [...state.bookings].sort((a,b)=> b.price - a.price).slice(0,5);
      $('#topRevenueList').innerHTML = top.length ? top.map(t => `<div style="display:flex;justify-content:space-between;padding:6px 0"><div><strong>${t.title}</strong><div class="small">${t.customerName} • ${t.type}</div></div><div style="font-weight:700">${formatMoney(t.price)}</div></div>`).join('') : '<div class="small">No bookings yet</div>';

      // recent
      renderRecent();
    }

    function renderPopularRoutes(){
      // simple tally
      const routes = {};
      state.bookings.filter(b=>b.type==='flight').forEach(f => routes[f.title] = (routes[f.title]||0)+1);
      const arr = Object.entries(routes).sort((a,b)=>b[1]-a[1]).slice(0,5);
      $('#popularRoutes').innerHTML = arr.length ? arr.map(r=> `<div style="padding:8px;border-radius:8px;background:rgba(255,255,255,0.01);margin-bottom:6px"><strong>${r[0]}</strong><div class="small">${r[1]} bookings</div></div>`).join('') : '<div class="small">No flights yet</div>';
    }

    function renderTourInsights(){
      const tours = {};
      state.bookings.filter(b=>b.type==='tour').forEach(t => tours[t.title] = (tours[t.title]||0)+1);
      const arr = Object.entries(tours).sort((a,b)=>b[1]-a[1]).slice(0,5);
      $('#tourInsights').innerHTML = arr.length ? arr.map(t=> `<div style="padding:8px;border-radius:8px;background:rgba(255,255,255,0.01);margin-bottom:6px"><strong>${t[0]}</strong><div class="small">${t[1]} bookings</div></div>`).join('') : '<div class="small">No tours yet</div>';
    }

    /*********************
     * Calendar helpers & initial population
     *********************/
    function refreshAll(){
      renderSectionTables();
      renderCustomers();
      renderAllBookings();
      refreshSummary();
      renderPopularRoutes();
      renderTourInsights();
      renderCalendar();
      renderDailyOccupancyChart();
      renderAnalyticsCharts();
      // update year in footer
      $('#year').textContent = new Date().getFullYear();
    }

    // initial render
    refreshAll();

    // wire up dashboard recent render (already called in refreshAll)
    // on load, set listeners for deletions in hotel/flight/tour (renderSectionTables will attach)
    // also re-render charts when data changes
    // listen for storage events to sync across tabs
    window.addEventListener('storage', (e) => {
      if(e.key === STORAGE_KEY){
        state = loadState();
        refreshAll();
      }
    });

    // end of file
  </script>
</body>
</html>
