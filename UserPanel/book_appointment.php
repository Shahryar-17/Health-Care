<?php
// Start a new session or resume the existing one
session_start();
// Include the database connection file
include_once 'includes/db_connect.php';

// Security Check: Make sure the user is a logged-in patient and the necessary session variables are set.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient' || !isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$doctor_id = isset($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : 0;
$doctor_data = null;
$booked_appointments = [];
// Renamed this array to reflect its new purpose: storing dates the doctor has blocked
$unavailable_slots = []; 

// Fetch the doctor's details if a valid ID is provided
if ($doctor_id > 0) {
    // Fetch doctor's details
    $stmt = $conn->prepare("SELECT d.first_name, d.last_name, d.specialty, c.name AS city_name
                             FROM doctors AS d
                             JOIN cities AS c ON d.city_id = c.id
                             WHERE d.id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $doctor_data = $result->fetch_assoc();
        } else {
            $message = "Doctor not found.";
        }
        $stmt->close();
    } else {
        $message = "Error preparing doctor details query: " . $conn->error;
    }

    // UPDATED: Fetch all availability blocks for the doctor, including start and end times
    $stmt = $conn->prepare("SELECT availability_date, start_time, end_time FROM doctor_availability WHERE doctor_id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $date = $row['availability_date'];
            // Store the time blocks in an array keyed by date
            if (!isset($unavailable_slots[$date])) {
                $unavailable_slots[$date] = [];
            }
            $unavailable_slots[$date][] = [
                'start_time' => $row['start_time'],
                'end_time' => $row['end_time']
            ];
        }
        $stmt->close();
    } else {
        $message = "Error preparing availability query: " . $conn->error;
    }

    // Fetch all existing appointments for this doctor to determine booked slots
    $stmt = $conn->prepare("SELECT appointment_date, appointment_time FROM appointments WHERE doctor_id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $date = $row['appointment_date'];
            $time = $row['appointment_time'];
            if (!isset($booked_appointments[$date])) {
                $booked_appointments[$date] = [];
            }
            $booked_appointments[$date][] = $time;
        }
        $stmt->close();
    } else {
        $message = "Error preparing appointments query: " . $conn->error;
    }

} else {
    $message = "Invalid doctor ID.";
}

// Handle form submission to book the appointment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    $patient_id = $_SESSION['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $booking_date = date("Y-m-d H:i:s");
    $status = 'pending';

    // Back-end validation: check if the selected time slot is blocked
    $is_blocked = false;
    if (isset($unavailable_slots[$appointment_date])) {
        foreach ($unavailable_slots[$appointment_date] as $slot) {
            // Check if the appointment time falls within a blocked range
            if ($appointment_time >= $slot['start_time'] && $appointment_time < $slot['end_time']) {
                $is_blocked = true;
                break;
            }
        }
    }

    if ($is_blocked) {
        $message = "This time slot is not available. Please select an available slot.";
    } elseif (isset($booked_appointments[$appointment_date]) && in_array($appointment_time, $booked_appointments[$appointment_date])) {
        $message = "This time slot is no longer available. Please select another.";
    } else {
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, booking_date, status) VALUES (?, ?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("iissss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $booking_date, $status);
            if ($stmt->execute()) {
                header("Location: book_appointment.php?doctor_id=" . htmlspecialchars($doctor_id) . "&status=success");
                exit();
            } else {
                $message = "Error booking appointment: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing booking query: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book an Appointment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .main {
            display: flex;
            justify-content: center;
        }

        .contain {
            max-width: 800px;
            width: 100%;
            margin-top: 20px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        h2 {
            text-align: center;
            color: #a5c422 !important;
            font-weight: 600;
            margin-bottom: 30px !important;
        }

        h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 1rem !important;
            text-align: center;
        }

        p {
            color: #555;
            margin: 5px 0 !important;
        }

        strong {
            color: #546606ff;
            margin-right: 1rem;
        }

        form {
            margin-top: 20px;
        }

        .calendar-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .calendar-header button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: #a5c422;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            text-align: center;
        }

        .day {
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            background-color: #f0f0f0;
            transition: background-color 0.3s;
        }

        .day.available:hover {
            background-color: #c8e6c9;
        }

        .day.unavailable {
            background-color: #fce4ec;
            cursor: not-allowed;
            color: #999;
        }

        .day.today {
            border: 2px solid #a5c422;
        }

        .day.selected {
            background-color: #a5c422;
            color: white;
        }

        .day-name {
            font-weight: bold;
            color: #555;
            padding: 5px;
        }

        .time-slots {
            display: none;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .time-slot {
            padding: 8px 12px;
            border-radius: 5px;
            background-color: #a5c422;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .time-slot.selected {
            background-color: #546606ff;
        }

        .time-slot.booked {
            background-color: #ccc;
            cursor: not-allowed;
        }

        input[type="submit"] {
            width: 100%;
            padding: 15px;
            background-color: #a5c422;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.7rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #546606ff;
        }

        .message-box {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #f0fdf4;
            color: #15803d;
            padding: 2rem;
            border-radius: 0.5rem;
            border: 1px solid #22c55e;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-family: sans-serif;
            text-align: center;
            z-index: 1000;
        }

        .message-box button {
            background-color: #22c55e;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            margin-top: 1rem;
            border-radius: 0.25rem;
            cursor: pointer;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <?php include_once 'includes/header.php'; ?>
    <div class="main">
        <div class="contain">
            <h2>Book an Appointment</h2>

            <?php if (!empty($message)): ?>
                <p class="error-message"><?php echo $message; ?></p>
            <?php endif; ?>

            <?php if ($doctor_data): ?>
                <h3>Dr.
                    <?php echo htmlspecialchars($doctor_data['first_name']) . " " . htmlspecialchars($doctor_data['last_name']); ?>
                </h3>
                <p><strong>Specialty:</strong> <?php echo htmlspecialchars($doctor_data['specialty']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($doctor_data['city_name']); ?></p>

                <div class="calendar-container">
                    <div class="calendar-header">
                        <button id="prev-month">&lt;</button>
                        <h4 id="current-month-year"></h4>
                        <button id="next-month">&gt;</button>
                    </div>
                    <div class="calendar-grid" id="calendar">
                        <!-- Day names will be added dynamically by JS -->
                    </div>
                </div>

                <div id="time-slots" class="time-slots">
                    <!-- Time slots will be dynamically loaded here -->
                </div>

                <form action="book_appointment.php?doctor_id=<?php echo htmlspecialchars($doctor_id); ?>" method="post">
                    <input type="hidden" id="appointment_date" name="appointment_date" required>
                    <input type="hidden" id="appointment_time" name="appointment_time" required>
                    <input type="hidden" name="book_appointment" value="1">
                    <input type="submit" value="Book Appointment" id="submit-button" disabled>
                </form>
            <?php else: ?>
                <p>Could not find doctor details. Please go back to the <a href="search_doctors.php">search page</a>.</p>
            <?php endif; ?>
        </div>
    </div>

    <div id="success-message-box" class="message-box">
        <p>Appointment booked successfully!</p>
        <button onclick="closeMessageBox()">OK</button>
    </div>

    <script>
        // PHP data to JavaScript
        const unavailableSlots = <?php echo json_encode($unavailable_slots); ?>;
        const bookedAppointments = <?php echo json_encode($booked_appointments); ?>;
        const doctorId = <?php echo json_encode($doctor_id); ?>;

        // Calendar variables
        const calendarEl = document.getElementById('calendar');
        const monthYearEl = document.getElementById('current-month-year');
        const timeSlotsEl = document.getElementById('time-slots');
        const appointmentDateInput = document.getElementById('appointment_date');
        const appointmentTimeInput = document.getElementById('appointment_time');
        const submitButton = document.getElementById('submit-button');

        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth();
        let selectedDate = null;
        let selectedTime = null;

        // Function to render the calendar
        function renderCalendar() {
            calendarEl.innerHTML = ''; // Clear previous grid
            const today = new Date();
            const firstDayOfMonth = new Date(currentYear, currentMonth, 1);
            const lastDayOfMonth = new Date(currentYear, currentMonth + 1, 0);
            const startDay = firstDayOfMonth.getDay(); // 0 for Sunday, 1 for Monday, etc.

            // Set month and year header
            monthYearEl.textContent = firstDayOfMonth.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });

            // Day names
            ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(dayName => {
                const dayNameEl = document.createElement('div');
                dayNameEl.className = 'day-name';
                dayNameEl.textContent = dayName;
                calendarEl.appendChild(dayNameEl);
            });

            // Add empty divs for preceding days
            for (let i = 0; i < startDay; i++) {
                calendarEl.innerHTML += '<div></div>';
            }

            // Loop through days of the month
            for (let day = 1; day <= lastDayOfMonth.getDate(); day++) {
                const date = new Date(Date.UTC(currentYear, currentMonth, day));
                const dayEl = document.createElement('div');
                dayEl.textContent = day;
                dayEl.className = 'day';

                const isToday = today.getDate() === day && today.getMonth() === currentMonth && today.getFullYear() === currentYear;
                if (isToday) {
                    dayEl.classList.add('today');
                }

                const dateString = date.toISOString().split('T')[0];

                const isPastDate = date < new Date(today.getFullYear(), today.getMonth(), today.getDate());

                // The day is available if it's not a past date.
                // The time-based availability is now handled when the user clicks on the day.
                if (!isPastDate) {
                    dayEl.classList.add('available');
                    dayEl.addEventListener('click', () => {
                        // Deselect any previously selected day
                        const oldSelected = document.querySelector('.day.selected');
                        if (oldSelected) {
                            oldSelected.classList.remove('selected');
                        }
                        dayEl.classList.add('selected');
                        selectedDate = dateString;
                        showTimeSlots(dateString);
                    });
                } else {
                    dayEl.classList.add('unavailable');
                    // Prevent any pointer events for past/blocked dates
                    dayEl.style.pointerEvents = 'none';
                }

                calendarEl.appendChild(dayEl);
            }
        }

        // Function to show time slots for a given date
        function showTimeSlots(dateString) {
            timeSlotsEl.innerHTML = '';
            selectedTime = null;
            submitButton.disabled = true;

            timeSlotsEl.style.display = 'flex';
            const bookedTimesForDay = bookedAppointments[dateString] || [];
            const blockedTimeRanges = unavailableSlots[dateString] || [];


            // Generate a standard set of time slots from 9am to 5pm
            const startTime = new Date(2000, 0, 1, 9, 0, 0);
            const endTime = new Date(2000, 0, 1, 17, 0, 0);
            const interval = 30; // 30 minutes interval

            let currentTime = startTime;
            while (currentTime < endTime) {
                const timeString = currentTime.toTimeString().substring(0, 8);
                const displayTime = currentTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                const timeSlotEl = document.createElement('div');
                timeSlotEl.textContent = displayTime;
                timeSlotEl.className = 'time-slot';

                // Check if the current time slot is in a booked appointment or a blocked availability range
                const isBooked = bookedTimesForDay.includes(timeString);
                let isBlocked = false;
                
                // Check each blocked time range for the selected date
                for (const range of blockedTimeRanges) {
                    // Check if the current time slot falls within a blocked range
                    if (timeString >= range.start_time && timeString < range.end_time) {
                        isBlocked = true;
                        break;
                    }
                }

                if (isBooked || isBlocked) {
                    timeSlotEl.classList.add('booked');
                    timeSlotEl.style.cursor = 'not-allowed';
                } else {
                    timeSlotEl.addEventListener('click', () => {
                        const oldSelected = document.querySelector('.time-slot.selected');
                        if (oldSelected) {
                            oldSelected.classList.remove('selected');
                        }
                        timeSlotEl.classList.add('selected');
                        selectedTime = timeString;
                        appointmentDateInput.value = selectedDate;
                        appointmentTimeInput.value = selectedTime;
                        submitButton.disabled = false;
                    });
                }
                timeSlotsEl.appendChild(timeSlotEl);

                // Increment time by the interval
                currentTime.setMinutes(currentTime.getMinutes() + interval);
            }
        }

        // Navigation for calendar
        document.getElementById('prev-month').addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        });

        document.getElementById('next-month').addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        });

        // Initial render
        renderCalendar();

        // Function to get a URL parameter
        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            var results = regex.exec(location.search);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }

        // Function to show the message box
        function showMessageBox() {
            var messageBox = document.getElementById('success-message-box');
            messageBox.style.display = 'block';
        }

        // Function to close the message box
        function closeMessageBox() {
            var messageBox = document.getElementById('success-message-box');
            messageBox.style.display = 'none';
        }

        // Check for the 'status=success' parameter on page load
        window.onload = function () {
            if (getUrlParameter('status') === 'success') {
                showMessageBox();
            }
        };
    </script>
    <?php
    include 'includes/footer.php';
    ?>
</body>

</html>
