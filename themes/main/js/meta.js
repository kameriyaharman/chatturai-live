/* ───────────────────────────────────────────── 
Meta Pixel + Conversions API bridge 
Niche ki 2 values bharni hain 
───────────────────────────────────────────── */ 
var META_PIXEL_ID = '1973137406794531'; // Events Manager wali pixel id 
var META_ENDPOINT = 'https://chatturai.com/site/meta-track'; // Step 2 wali PHP file ka path 
(function(){ 
/* ── Meta Pixel ka base code ── */ 
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod? n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n; n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0; t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)} (window,document,'script','https://connect.facebook.net/en_US/fbevents.js'); fbq('init', META_PIXEL_ID); 
fbq('track', 'PageView'); 
/* ── cookie helpers ── */ 
function getCookie(name){ 
var m = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)'); return m ? m.pop() : null; 
}function setCookie(name, value, days){ 
var d = new Date(); 
d.setTime(d.getTime() + days*86400000); 
document.cookie = name + '=' + value + ';expires=' + d.toUTCString() 

} 
+ ';path=/;SameSite=Lax'; 

/* ── _fbc cookie ── 
_fbc tabhi banti hai jab user ad se aata hai, URL mein fbclid hota hai. Kabhi kabhi ye cookie nahi banti. Agar URL mein fbclid hai par cookie nahi hai, to hum khud bana denge. Warna Meta ko pata hi nahi chalega ki ye banda kis ad se aaya tha, aur attribution kharab ho jaayegi. */ (function(){ 
if (getCookie('_fbc')) return; 
var id = new URLSearchParams(location.search).get('fbclid'); 
if (id) setCookie('_fbc', 'fb.1.' + Date.now() + '.' + id, 90); })(); 
/* ── Meta ke standard events ki list ── 
Is list wale naam 'track' se jaate hain. 
Jo list mein nahi hai, jaise humara 'Bookings', wo 'trackCustom' se. ⚠ Custom naam ke saath 'track' use kiya to pixel usko chupchaap drop kar deta hai, koi error bhi nahi aata. */ 
var STANDARD = ['AddPaymentInfo','AddToCart','AddToWishlist','CompleteRegistration', 'Contact','CustomizeProduct','Donate','FindLocation','InitiateCheckout','Lead', 'Purchase','Schedule','Search','StartTrial','SubmitApplication','Subscribe', 'ViewContent']; 
/* ── Ye function har page call karega ── */ 
window.metaEvent = function(eventName, userData, customData){ 
// ek unique id, jo dono copies mein same jaayegi. 
// yahi id Meta ko batati hai ki dono ek hi event hain. 
var eventId = (window.crypto && crypto.randomUUID) 
? crypto.randomUUID() 
: Date.now() + '-' + Math.random().toString(16).slice(2); 
// ── COPY 1: browser pixel ── 
if (window.fbq) { 
var method = STANDARD.indexOf(eventName) > -1 ? 'track' : 'trackCustom'; 
fbq(method, eventName, customData || {}, { eventID: eventId }); } 
// ── COPY 2: hamara server ── 
try { 
fetch(META_ENDPOINT, { 
method: 'POST', 
headers: { 'Content-Type': 'application/json' }, 
body: JSON.stringify({ 
event_name: eventName, 
event_id: eventId, // same id, yahi dedup karta hai event_source_url: location.href, 
user_data: userData || {}, // raw bhejna hai, server hash karega custom_data: customData || {}, 
fbp: getCookie('_fbp'), 
fbc: getCookie('_fbc') 
}), 
// ⚠ keepalive zaroori hai. Iske bina jab user form submit karke // page chhod deta hai, to request beech mein hi mar jaati hai // aur event kabhi server tak pahunchta hi nahi. 
keepalive: true 
}).catch(function(){}); 
} catch(e){} 
};
})(); 