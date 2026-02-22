import React from 'react';

export default function useGetGreetings() {
  const currentTime = new Date();
  const currentHour = currentTime.getHours();
  let greetings = '';
  if (currentHour < 12) {
    greetings = 'Good Morning';
  } else if (currentHour < 18) {
    greetings = 'Good Afternoon';
  } else {
    greetings = 'Good Evening';
  }
  return { greetings };
}
