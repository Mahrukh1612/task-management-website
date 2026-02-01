console.log("mahrukh");

// Scroll buttons
const getStartedBtn = document.getElementById('getStartedBtn');
const getStartedtodayBtn = document.getElementById('getStartedtodayBtn');
const CTAsection = document.getElementById('CTA');
const Pricingsection = document.getElementById('pricing');

getStartedBtn.addEventListener('click', () => {
    CTAsection.scrollIntoView({ behavior: 'smooth' });
});

getStartedtodayBtn.addEventListener('click', () => {
    Pricingsection.scrollIntoView({ behavior: 'smooth' });
});

// Pricing form
function openForm(plan) {
    document.getElementById("pricingForm").style.display = "block";
    document.getElementById("planTitle").innerText = plan + " Plan Subscription";
    document.getElementById("selectedPlan").value = plan;
}

function closeForm() {
    document.getElementById("pricingForm").style.display = "none";
}
