
import { initializeApp } from "firebase/app";
import { getAuth } from "firebase/auth";

const firebaseConfig = {
  apiKey: "AIzaSyAN-faCdGcZEcL26WuYomVXP4HqWv8y22g",
  authDomain: "tattoo-a994a.firebaseapp.com",
  databaseURL: "https://tattoo-a994a-default-rtdb.firebaseio.com",
  projectId: "tattoo-a994a",
  storageBucket: "tattoo-a994a.appspot.com",
  messagingSenderId: "874119750866",
  appId: "1:874119750866:web:a46831b6a3cde1df00790b"
};


const app = initializeApp(firebaseConfig);

export const auth = getAuth(app)