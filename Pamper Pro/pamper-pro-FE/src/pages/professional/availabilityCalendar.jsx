import React from 'react';

export default function AvailabilityCalendar() {
  return (
    <div className="min-h-[60vh] px-6 py-10 md:px-12">
      <h1 className="text-3xl font-semibold text-[#0A2E2E] mb-6">Availability Calendar</h1>
      <div className="max-w-4xl">
        <div className="rounded-2xl bg-white p-6 shadow-lg border border-gray-200">
          <p className="text-[#4A4A4A]">
            This is the availability calendar page. Here you can manage your availability schedule.
          </p>
        </div>
      </div>
    </div>
  );
}
