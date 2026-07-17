importScripts('https://www.gstatic.com/firebasejs/8.2.0/firebase.js');
importScripts('https://www.gstatic.com/firebasejs/8.2.0/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.2.0/firebase-messaging.js');








const config = {
 apiKey: "AIzaSyC-rBxL2lIKdMfX2pis913e20uNkrHwMxE",
  authDomain: "uni4u-727f6.firebaseapp.com",
  projectId: "uni4u-727f6",
  storageBucket: "uni4u-727f6.firebasestorage.app",
  messagingSenderId: "614162824978",
  appId: "1:614162824978:web:cc71c4533fdfa3fad6fdcb",
  measurementId: "G-5W1D36SJ1B"
};
firebase.initializeApp(config);
const fcm=firebase.messaging();
fcm.getToken({
    vapidKey:""
}).then((token)=>{
});



fcm.onBackgroundMessage((data)=>{
})