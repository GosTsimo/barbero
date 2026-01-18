/**
 * BARBER AVAILABILITY & CALENDAR API - Frontend Examples
 * Examples for consuming the API in a frontend application
 */

// Configuration
const API_BASE_URL = 'http://localhost:8000/api';
const HEADERS = {
  'Content-Type': 'application/json',
  'Authorization': `Bearer ${localStorage.getItem('token')}`
};

// ============================================================
// 1. GET - Récupérer les horaires de travail
// ============================================================
async function getWorkingHours() {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/working-hours`, {
      method: 'GET',
      headers: HEADERS,
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Working Hours:', data.data);

    // Display working hours
    const workingHours = data.data.working_hours;
    workingHours.forEach(day => {
      console.log(`${day.day}: ${day.is_active ? day.start_time + ' - ' + day.end_time : 'Fermé'}`);
    });

    return data.data;
  } catch (error) {
    console.error('Error fetching working hours:', error);
    throw error;
  }
}

// ============================================================
// 2. PUT - Mettre à jour les horaires de travail
// ============================================================
async function updateWorkingHours(workingHours) {
  /**
   * workingHours format:
   * [
   *   { day_of_week: 0, is_active: false, start_time: null, end_time: null },
   *   { day_of_week: 1, is_active: true, start_time: "09:00", end_time: "18:00" },
   *   ...
   * ]
   */
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/working-hours`, {
      method: 'PUT',
      headers: HEADERS,
      body: JSON.stringify({ working_hours: workingHours }),
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Working hours updated:', data);
    return data.data;
  } catch (error) {
    console.error('Error updating working hours:', error);
    throw error;
  }
}

// Example usage
const newWorkingHours = [
  { day_of_week: 0, is_active: false, start_time: null, end_time: null }, // Dimanche fermé
  { day_of_week: 1, is_active: true, start_time: "09:00", end_time: "18:00" }, // Lundi
  { day_of_week: 2, is_active: true, start_time: "09:00", end_time: "18:00" }, // Mardi
  { day_of_week: 3, is_active: true, start_time: "09:00", end_time: "18:00" }, // Mercredi
  { day_of_week: 4, is_active: true, start_time: "09:00", end_time: "18:00" }, // Jeudi
  { day_of_week: 5, is_active: true, start_time: "09:00", end_time: "20:00" }, // Vendredi (fermeture plus tard)
  { day_of_week: 6, is_active: true, start_time: "10:00", end_time: "18:00" }, // Samedi
];

// updateWorkingHours(newWorkingHours);

// ============================================================
// 3. PUT - Configurer les pauses automatiques
// ============================================================
async function updateAutoBreaks(enableAutoBreaks, breakDuration = 15, breakIntervalHours = 4) {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/auto-breaks`, {
      method: 'PUT',
      headers: HEADERS,
      body: JSON.stringify({
        enable_auto_breaks: enableAutoBreaks,
        break_duration: enableAutoBreaks ? breakDuration : null,
        break_interval_hours: enableAutoBreaks ? breakIntervalHours : null,
      }),
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Auto breaks updated:', data);
    return data.data;
  } catch (error) {
    console.error('Error updating auto breaks:', error);
    throw error;
  }
}

// Example: Enable 15 min breaks every 4 hours
// updateAutoBreaks(true, 15, 4);

// ============================================================
// 4. GET - Récupérer les jours de congés
// ============================================================
async function getHolidays() {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/holidays`, {
      method: 'GET',
      headers: HEADERS,
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Holidays:', data.data);

    // Display holidays
    data.data.holidays.forEach(holiday => {
      console.log(`${holiday.start_date} à ${holiday.end_date}: ${holiday.reason}`);
    });

    return data.data.holidays;
  } catch (error) {
    console.error('Error fetching holidays:', error);
    throw error;
  }
}

// ============================================================
// 5. POST - Ajouter un congé
// ============================================================
async function createHoliday(startDate, endDate, reason, description = '') {
  /**
   * startDate, endDate format: "2026-02-10" (YYYY-MM-DD)
   */
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/holidays`, {
      method: 'POST',
      headers: HEADERS,
      body: JSON.stringify({
        start_date: startDate,
        end_date: endDate,
        reason: reason,
        description: description,
      }),
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Holiday created:', data);
    return data.data;
  } catch (error) {
    console.error('Error creating holiday:', error);
    throw error;
  }
}

// Example: Create a vacation
// createHoliday('2026-02-10', '2026-02-15', 'Vacances', 'Vacances en montagne');

// ============================================================
// 6. DELETE - Supprimer un congé
// ============================================================
async function deleteHoliday(holidayId) {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/holidays/${holidayId}`, {
      method: 'DELETE',
      headers: HEADERS,
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Holiday deleted:', data);
    return data.data;
  } catch (error) {
    console.error('Error deleting holiday:', error);
    throw error;
  }
}

// Example: Delete a holiday
// deleteHoliday(1);

// ============================================================
// 7. PUT - Synchronisation calendrier
// ============================================================
async function updateCalendarSync(googleEnabled = false, outlookEnabled = false, appleEnabled = false, tokens = {}) {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/calendar-sync`, {
      method: 'PUT',
      headers: HEADERS,
      body: JSON.stringify({
        google_calendar_enabled: googleEnabled,
        outlook_calendar_enabled: outlookEnabled,
        apple_calendar_enabled: appleEnabled,
        google_calendar_token: tokens.google || null,
        outlook_calendar_token: tokens.outlook || null,
        apple_calendar_token: tokens.apple || null,
      }),
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Calendar sync updated:', data);
    return data.data;
  } catch (error) {
    console.error('Error updating calendar sync:', error);
    throw error;
  }
}

// Example: Enable Google Calendar sync
// updateCalendarSync(true, false, false, { google: 'ya29.a0AfH6SMB...' });

// ============================================================
// 8. GET - Planning complet du coiffeur
// ============================================================
async function getMySchedule() {
  try {
    const response = await fetch(`${API_BASE_URL}/barber/me/schedule`, {
      method: 'GET',
      headers: HEADERS,
    });

    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    const data = await response.json();
    console.log('Complete schedule:', data.data);

    // Display schedule
    const schedule = data.data;
    console.log(`Coiffeur: ${schedule.barber_name}`);
    console.log('Horaires de travail:');
    schedule.working_hours.forEach(day => {
      console.log(`  ${day.day}: ${day.is_working ? day.start_time + ' - ' + day.end_time : 'Fermé'}`);
    });

    console.log(`\nRendez-vous à venir (${schedule.total_reservations_next_7_days}):`);
    schedule.upcoming_reservations.forEach(res => {
      console.log(`  ${res.date} ${res.time} - ${res.client_name} (${res.service}) [${res.status}]`);
    });

    console.log('\nCongés:');
    schedule.holidays.forEach(holiday => {
      console.log(`  ${holiday.start_date} à ${holiday.end_date}: ${holiday.reason}`);
    });

    return schedule;
  } catch (error) {
    console.error('Error fetching schedule:', error);
    throw error;
  }
}

// ============================================================
// REACT COMPONENT EXAMPLE
// ============================================================

import React, { useState, useEffect } from 'react';

function BarberAvailability() {
  const [workingHours, setWorkingHours] = useState([]);
  const [holidays, setHolidays] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    setLoading(true);
    try {
      const [hoursData, holidaysData] = await Promise.all([
        getWorkingHours(),
        getHolidays(),
      ]);
      setWorkingHours(hoursData.working_hours);
      setHolidays(holidaysData);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const handleUpdateHours = async (hours) => {
    try {
      await updateWorkingHours(hours);
      loadData();
    } catch (err) {
      setError(err.message);
    }
  };

  const handleAddHoliday = async (startDate, endDate, reason) => {
    try {
      await createHoliday(startDate, endDate, reason);
      loadData();
    } catch (err) {
      setError(err.message);
    }
  };

  if (loading) return <div>Loading...</div>;
  if (error) return <div>Error: {error}</div>;

  return (
    <div>
      <h1>Gestion des disponibilités</h1>

      <section>
        <h2>Horaires de travail</h2>
        {workingHours.map(day => (
          <div key={day.day_of_week}>
            <label>
              <input
                type="checkbox"
                checked={day.is_active}
                onChange={(e) => {
                  // Update handler
                }}
              />
              {day.day}
              {day.is_active && ` ${day.start_time} - ${day.end_time}`}
            </label>
          </div>
        ))}
      </section>

      <section>
        <h2>Congés</h2>
        {holidays.map(holiday => (
          <div key={holiday.id}>
            <p>
              {holiday.start_date} à {holiday.end_date}: {holiday.reason}
            </p>
            <button onClick={() => deleteHoliday(holiday.id)}>Supprimer</button>
          </div>
        ))}

        <h3>Ajouter un congé</h3>
        <form
          onSubmit={(e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            handleAddHoliday(
              formData.get('start_date'),
              formData.get('end_date'),
              formData.get('reason')
            );
            e.target.reset();
          }}
        >
          <input type="date" name="start_date" required />
          <input type="date" name="end_date" required />
          <input type="text" name="reason" placeholder="Raison" required />
          <button type="submit">Ajouter</button>
        </form>
      </section>
    </div>
  );
}

export default BarberAvailability;

// ============================================================
// VUE.JS EXAMPLE
// ============================================================

/*
<template>
  <div class="barber-availability">
    <h1>Gestion des disponibilités</h1>

    <section v-if="loading">Chargement...</section>
    <section v-if="error" class="error">{{ error }}</section>

    <section v-else>
      <h2>Horaires de travail</h2>
      <div v-for="day in workingHours" :key="day.day_of_week">
        <label>
          <input v-model="day.is_active" type="checkbox" />
          {{ day.day }}
          <span v-if="day.is_active">{{ day.start_time }} - {{ day.end_time }}</span>
        </label>
      </div>
      <button @click="saveWorkingHours">Enregistrer</button>

      <h2>Congés</h2>
      <div v-for="holiday in holidays" :key="holiday.id">
        <p>{{ holiday.start_date }} à {{ holiday.end_date }}: {{ holiday.reason }}</p>
        <button @click="removeHoliday(holiday.id)">Supprimer</button>
      </div>

      <h3>Ajouter un congé</h3>
      <form @submit.prevent="addNewHoliday">
        <input v-model="newHoliday.start_date" type="date" required />
        <input v-model="newHoliday.end_date" type="date" required />
        <input v-model="newHoliday.reason" type="text" placeholder="Raison" required />
        <button type="submit">Ajouter</button>
      </form>
    </section>
  </div>
</template>

<script>
export default {
  data() {
    return {
      workingHours: [],
      holidays: [],
      loading: false,
      error: null,
      newHoliday: { start_date: '', end_date: '', reason: '' },
    };
  },
  mounted() {
    this.loadData();
  },
  methods: {
    async loadData() {
      this.loading = true;
      try {
        const [hoursData, holidaysData] = await Promise.all([
          getWorkingHours(),
          getHolidays(),
        ]);
        this.workingHours = hoursData.working_hours;
        this.holidays = holidaysData;
      } catch (err) {
        this.error = err.message;
      } finally {
        this.loading = false;
      }
    },
    async saveWorkingHours() {
      try {
        await updateWorkingHours(this.workingHours);
        alert('Horaires enregistrés');
      } catch (err) {
        this.error = err.message;
      }
    },
    async addNewHoliday() {
      try {
        await createHoliday(
          this.newHoliday.start_date,
          this.newHoliday.end_date,
          this.newHoliday.reason
        );
        this.newHoliday = { start_date: '', end_date: '', reason: '' };
        this.loadData();
      } catch (err) {
        this.error = err.message;
      }
    },
    async removeHoliday(holidayId) {
      try {
        await deleteHoliday(holidayId);
        this.loadData();
      } catch (err) {
        this.error = err.message;
      }
    },
  },
};
</script>
*/
