// ============================================================================
// Available Slots API - Frontend Integration Examples
// ============================================================================

// Example 1: Using Fetch API (JavaScript)
// ============================================================================

/**
 * Fetch available slots for a barber
 * @param {number} salonId - ID of the salon
 * @param {number} serviceId - ID of the service
 * @param {number} barberId - ID of the barber
 * @param {string} date - Date in format YYYY-MM-DD
 * @returns {Promise<Object>} Response data
 */
async function getAvailableSlots(salonId, serviceId, barberId, date) {
  try {
    const response = await fetch(
      `/api/v1/client/salons/${salonId}/services/${serviceId}/barbers/${barberId}/available-slots?date=${date}`,
      {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      }
    );

    if (!response.ok) {
      throw new Error(`API returned status ${response.status}`);
    }

    const data = await response.json();
    return data;
  } catch (error) {
    console.error('Error fetching available slots:', error);
    throw error;
  }
}

// Usage:
// const slots = await getAvailableSlots(12, 15, 6, '2026-02-04');
// if (slots.success) {
//   console.log('Available slots:', slots.data.available_slots);
// }


// Example 2: Using Axios (JavaScript/TypeScript)
// ============================================================================

import axios from 'axios';

/**
 * TypeScript interfaces for the API response
 */
interface AvailableSlot {
  start_time: string;
  end_time: string;
}

interface WorkingHours {
  start: string;
  end: string;
}

interface AvailableSlotsData {
  id_salon: number;
  id_service: number;
  id_barber: number;
  service_name: string;
  service_duration: number;
  barber_name: string;
  date: string;
  working_hours: WorkingHours;
  available_slots: AvailableSlot[];
  total_slots: number;
}

interface AvailableSlotsResponse {
  success: boolean;
  message: string;
  data: AvailableSlotsData;
  debug: string[] | null;
  error?: string;
}

/**
 * Fetch available slots using Axios
 */
async function getAvailableSlotsAxios(
  salonId: number,
  serviceId: number,
  barberId: number,
  date: string
): Promise<AvailableSlotsResponse> {
  try {
    const response = await axios.get<AvailableSlotsResponse>(
      `/api/v1/client/salons/${salonId}/services/${serviceId}/barbers/${barberId}/available-slots`,
      {
        params: { date },
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      }
    );

    return response.data;
  } catch (error) {
    if (axios.isAxiosError(error)) {
      console.error('Axios error:', error.response?.status, error.response?.data);
    }
    throw error;
  }
}


// Example 3: React Component
// ============================================================================

import React, { useState, useEffect } from 'react';

interface SlotsPickerProps {
  salonId: number;
  serviceId: number;
  barberId: number;
  onSlotSelected: (slot: AvailableSlot) => void;
}

const SlotsPicker: React.FC<SlotsPickerProps> = ({
  salonId,
  serviceId,
  barberId,
  onSlotSelected
}) => {
  const [date, setDate] = useState(new Date().toISOString().split('T')[0]);
  const [slots, setSlots] = useState<AvailableSlot[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [selectedSlot, setSelectedSlot] = useState<AvailableSlot | null>(null);

  // Fetch slots when date changes
  useEffect(() => {
    const fetchSlots = async () => {
      if (!date) return;

      setLoading(true);
      setError(null);

      try {
        const response = await getAvailableSlotsAxios(
          salonId,
          serviceId,
          barberId,
          date
        );

        if (response.success) {
          setSlots(response.data.available_slots);
        } else {
          setError(response.message);
          setSlots([]);
        }
      } catch (err) {
        setError('Failed to fetch available slots');
        setSlots([]);
      } finally {
        setLoading(false);
      }
    };

    fetchSlots();
  }, [date, salonId, serviceId, barberId]);

  const handleSlotClick = (slot: AvailableSlot) => {
    setSelectedSlot(slot);
    onSlotSelected(slot);
  };

  return (
    <div className="slots-picker">
      <div className="date-picker">
        <label htmlFor="date">Select Date:</label>
        <input
          id="date"
          type="date"
          value={date}
          onChange={(e) => setDate(e.target.value)}
          min={new Date().toISOString().split('T')[0]}
        />
      </div>

      {loading && <div className="loading">Loading slots...</div>}
      {error && <div className="error">{error}</div>}

      {!loading && slots.length > 0 && (
        <div className="slots-grid">
          <h3>Available Slots for {date}</h3>
          <div className="slots-list">
            {slots.map((slot, index) => (
              <button
                key={index}
                className={`slot-button ${
                  selectedSlot === slot ? 'selected' : ''
                }`}
                onClick={() => handleSlotClick(slot)}
              >
                {slot.start_time} - {slot.end_time}
              </button>
            ))}
          </div>
        </div>
      )}

      {!loading && slots.length === 0 && !error && (
        <div className="no-slots">No available slots for {date}</div>
      )}
    </div>
  );
};

export default SlotsPicker;


// Example 4: Vue Component (Vue 3 Composition API)
// ============================================================================

<template>
  <div class="slots-picker">
    <div class="date-picker">
      <label for="date">Select Date:</label>
      <input
        id="date"
        v-model="date"
        type="date"
        :min="today"
      />
    </div>

    <div v-if="loading" class="loading">Loading slots...</div>
    <div v-if="error" class="error">{{ error }}</div>

    <div v-if="!loading && slots.length > 0" class="slots-grid">
      <h3>Available Slots for {{ date }}</h3>
      <div class="slots-list">
        <button
          v-for="(slot, index) in slots"
          :key="index"
          :class="['slot-button', { selected: selectedSlot === slot }]"
          @click="selectSlot(slot)"
        >
          {{ slot.start_time }} - {{ slot.end_time }}
        </button>
      </div>
    </div>

    <div v-if="!loading && slots.length === 0 && !error" class="no-slots">
      No available slots for {{ date }}
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import axios from 'axios';

interface Props {
  salonId: number;
  serviceId: number;
  barberId: number;
}

interface AvailableSlot {
  start_time: string;
  end_time: string;
}

const props = defineProps<Props>();
const emit = defineEmits<{
  'slot-selected': [slot: AvailableSlot];
}>();

const date = ref(new Date().toISOString().split('T')[0]);
const today = ref(new Date().toISOString().split('T')[0]);
const slots = ref<AvailableSlot[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);
const selectedSlot = ref<AvailableSlot | null>(null);

const fetchSlots = async () => {
  if (!date.value) return;

  loading.value = true;
  error.value = null;

  try {
    const response = await axios.get<any>(
      `/api/v1/client/salons/${props.salonId}/services/${props.serviceId}/barbers/${props.barberId}/available-slots`,
      {
        params: { date: date.value }
      }
    );

    if (response.data.success) {
      slots.value = response.data.data.available_slots;
    } else {
      error.value = response.data.message;
      slots.value = [];
    }
  } catch (err) {
    error.value = 'Failed to fetch available slots';
    slots.value = [];
  } finally {
    loading.value = false;
  }
};

const selectSlot = (slot: AvailableSlot) => {
  selectedSlot.value = slot;
  emit('slot-selected', slot);
};

watch(() => date.value, fetchSlots, { immediate: true });
</script>

<style scoped>
.slots-picker {
  padding: 20px;
}

.date-picker {
  margin-bottom: 20px;
}

.date-picker label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
}

.date-picker input {
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
}

.slots-grid {
  margin-top: 20px;
}

.slots-grid h3 {
  margin-bottom: 16px;
}

.slots-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 10px;
}

.slot-button {
  padding: 10px;
  border: 2px solid #e0e0e0;
  border-radius: 4px;
  background: white;
  cursor: pointer;
  transition: all 0.3s ease;
}

.slot-button:hover {
  border-color: #4CAF50;
  background-color: #f5f5f5;
}

.slot-button.selected {
  border-color: #4CAF50;
  background-color: #4CAF50;
  color: white;
}

.loading,
.error,
.no-slots {
  padding: 16px;
  border-radius: 4px;
  text-align: center;
}

.loading {
  background-color: #e3f2fd;
  color: #1976d2;
}

.error {
  background-color: #ffebee;
  color: #c62828;
}

.no-slots {
  background-color: #fff3e0;
  color: #f57c00;
}
</style>


// Example 5: Complete Booking Flow
// ============================================================================

/**
 * Complete booking flow from salon selection to slot selection
 */
async function completeBookingFlow(
  salonId: number,
  serviceId: number,
  barberId: number,
  desiredDate: string
) {
  try {
    // Step 1: Verify salon is active
    const salonResponse = await axios.get(
      `/api/v1/client/salons/${salonId}`
    );
    
    if (!salonResponse.data.success) {
      throw new Error('Salon not found');
    }

    console.log('✅ Salon verified:', salonResponse.data.data.name);

    // Step 2: Get available barbers for the service
    const barbersResponse = await axios.get(
      `/api/v1/client/salons/${salonId}/available-barbers`,
      {
        params: { service_id: serviceId }
      }
    );

    if (!barbersResponse.data.success) {
      throw new Error('No available barbers for this service');
    }

    console.log('✅ Available barbers:', barbersResponse.data.data.available_barbers);

    // Step 3: Check if selected barber is available for the service
    const selectedBarber = barbersResponse.data.data.available_barbers.find(
      (b: any) => b.id_barber === barberId
    );

    if (!selectedBarber) {
      throw new Error('Selected barber does not offer this service');
    }

    console.log('✅ Barber is available for this service');

    // Step 4: Get available slots for the selected barber
    const slotsResponse = await getAvailableSlotsAxios(
      salonId,
      serviceId,
      barberId,
      desiredDate
    );

    if (!slotsResponse.success) {
      throw new Error(slotsResponse.message);
    }

    if (slotsResponse.data.available_slots.length === 0) {
      throw new Error('No available slots for this date');
    }

    console.log('✅ Available slots:', slotsResponse.data.available_slots);

    return {
      salon: salonResponse.data.data,
      barber: selectedBarber,
      slots: slotsResponse.data.available_slots,
      date: desiredDate
    };
  } catch (error) {
    console.error('❌ Booking flow error:', error);
    throw error;
  }
}


// Example 6: Error Handling
// ============================================================================

/**
 * Handle different error types from the API
 */
async function getAvailableSlotsWithErrorHandling(
  salonId: number,
  serviceId: number,
  barberId: number,
  date: string
) {
  try {
    const response = await axios.get<AvailableSlotsResponse>(
      `/api/v1/client/salons/${salonId}/services/${serviceId}/barbers/${barberId}/available-slots`,
      {
        params: { date }
      }
    );

    if (response.data.success) {
      return response.data.data;
    } else {
      // API returned success: false
      console.warn('API Error:', response.data.message);
      // Handle specific messages
      if (response.data.message.includes('not found')) {
        // Resource not found (404)
        throw new Error('Requested resource not found');
      } else if (response.data.message.includes("doesn't work")) {
        // Barber doesn't work at salon
        throw new Error('This barber does not work at this salon');
      }
      throw new Error(response.data.message);
    }
  } catch (error) {
    if (axios.isAxiosError(error)) {
      switch (error.response?.status) {
        case 404:
          console.error('Not found:', error.response.data.message);
          break;
        case 422:
          console.error('Validation error:', error.response.data.errors);
          break;
        case 500:
          console.error('Server error:', error.response.data.message);
          break;
        default:
          console.error('Error:', error.message);
      }
    }
    throw error;
  }
}


// Example 7: Date Formatting Utilities
// ============================================================================

/**
 * Utility functions for date handling
 */

/**
 * Get today's date in YYYY-MM-DD format
 */
function getTodayDate(): string {
  return new Date().toISOString().split('T')[0];
}

/**
 * Get tomorrow's date in YYYY-MM-DD format
 */
function getTomorrowDate(): string {
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  return tomorrow.toISOString().split('T')[0];
}

/**
 * Get a date N days from now
 */
function getDateInNDays(days: number): string {
  const date = new Date();
  date.setDate(date.getDate() + days);
  return date.toISOString().split('T')[0];
}

/**
 * Format time in HH:MM to readable format
 */
function formatTime(timeStr: string): string {
  const [hours, minutes] = timeStr.split(':');
  return `${hours}:${minutes}`;
}

/**
 * Format time range
 */
function formatTimeRange(startTime: string, endTime: string): string {
  return `${formatTime(startTime)} - ${formatTime(endTime)}`;
}

// Usage:
// const today = getTodayDate();
// const tomorrow = getTomorrowDate();
// const nextWeek = getDateInNDays(7);
// const formattedSlot = formatTimeRange('09:00', '09:30'); // "09:00 - 09:30"


// Export all functions for use in other modules
export {
  getAvailableSlots,
  getAvailableSlotsAxios,
  getAvailableSlotsWithErrorHandling,
  completeBookingFlow,
  getTodayDate,
  getTomorrowDate,
  getDateInNDays,
  formatTime,
  formatTimeRange,
  SlotsPicker,
  type AvailableSlot,
  type AvailableSlotsResponse,
  type AvailableSlotsData
};
