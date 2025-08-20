// Firebase Configurations
var firebaseConfig = {

    
    apiKey: "AIzaSyBcr0_WGG-4ZA3Ho_8gOM5642-MwWXNq9U",

  authDomain: "sgh-membership.firebaseapp.com",

  projectId: "sgh-membership",

  storageBucket: "sgh-membership.appspot.com",

  messagingSenderId: "35201564207",

  appId: "1:35201564207:web:e46b4778ca472f94dd90da",

  measurementId: "G-88RMXHS2TY"



};
// Initializing Firebase App
firebase.initializeApp(firebaseConfig);

// Initializing Cloud Messanging
const messaging = firebase.messaging();


// Registering Service worker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('./sw.js').then(res => {
        console.log("Register Success");
        messaging.useServiceWorker(res);
    }).catch(e => {
        console.log(e);
    });
}

// Subscribing to push Notifications
const subscribe = () => {
    const token = document.getElementById('token');
    // getting PushNotification permission from browser
    Notification.requestPermission().then(permission => {
        if (permission == "granted") {
            // if Permission is allowed then getting firebase messanging token from firebase
            messaging.getToken().then(currentToken => {
                console.log(currentToken);
                // displaying token in index file
                token.textContent = currentToken;
            });
        } else {
            token.textContent = "Permission not granted";
        }
    }).catch(e=>{
        token.textContent=e;
    });
};


// Sending Push Notifications
const sendPush = () => {
    // Getting From Data when button clicked
    const token = document.getElementById('usertoken').value;
    const notificationTitle = document.getElementById('title').value;
    const notificationBody = document.getElementById('body').value;

    // Adding data to payload for sending push notifications
    let body = {
        to: token,
        notification: {
            title: notificationTitle,
            body: notificationBody,
            click_action: "/",
        }
    };

    // Setting options for push notification
    const options = {
        method: "POST",
        headers: new Headers({
            // Add your server key after key=
            Authorization: "key=AAAACDItPi8:APA91bHUCerqQ7micA8jTXZkLO6fwUxNER_aoF-GB3GTPaTVIT-yDjPMK4PWcSeqfmpaAEmYa5p9Axh-YANVdexd7ky2dRBLAgn-2XmNRwnSBtvmKC3uPOIrtrCWOERA1pRTak25me1f",
            "Content-Type": "application/json"
        }),
        body: JSON.stringify(body)
    };

    // Sending Push notifications to user using fetch api
    fetch("https://fcm.googleapis.com/fcm/send", options)
        .then(res => res.json())
        .then(data => {
            if (data.failure == 1) {
                alert("Token Expire");
            } else {
                alert("Send Success");
            }
        })
        .catch(err => {
            alert(err);
        });
};