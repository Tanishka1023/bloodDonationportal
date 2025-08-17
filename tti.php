<!-- TTI Screening Section -->
<section class="tti-section">
  <div class="tti-container">
    <div class="tti-icon">🛡️</div>
    <h2>TTI Screening – Ensuring Safe Blood for All</h2>
    <p>
      At our blood donation center, every unit of blood undergoes 
      <strong>TTI (Transfusion-Transmissible Infections) screening</strong> 
      before it reaches a patient.
    </p>

    <h3>What is TTI Screening?</h3>
    <p>
      TTI screening means testing donated blood for infections that can spread 
      through transfusion. This vital step protects recipients from 
      life-threatening diseases.
    </p>

    <h3>We Test For:</h3>
    <ul>
      <li>✅ HIV 1 & 2 – Human Immunodeficiency Virus</li>
      <li>✅ HBV – Hepatitis B Virus</li>
      <li>✅ HCV – Hepatitis C Virus</li>
      <li>✅ Syphilis (<em>Treponema pallidum</em>)</li>
      <li>✅ Malaria parasites</li>
    </ul>

    <p class="tti-note">
      Only blood units that pass <strong>all tests</strong> are cleared for transfusion. 
      Your donation will help save lives — <strong>safely</strong>.
    </p>
  </div>
</section>

<style>
/* TTI Section Styles */
.tti-section {
  background: linear-gradient(to right, #ffdde1, #ff9a9e);
  padding: 40px 20px;
  font-family: Arial, sans-serif;
}

.tti-container {
  max-width: 800px;
  background: white;
  padding: 25px;
  border-radius: 12px;
  margin: auto;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  animation: fadeIn 1s ease-in-out;
}

.tti-icon {
  font-size: 50px;
  text-align: center;
  margin-bottom: 15px;
}

.tti-container h2 {
  text-align: center;
  color: #c0392b;
  margin-bottom: 15px;
}

.tti-container h3 {
  margin-top: 20px;
  color: #e74c3c;
}

.tti-container p {
  line-height: 1.6;
  color: #555;
}

.tti-container ul {
  list-style: none;
  padding-left: 0;
}

.tti-container li {
  margin: 8px 0;
  padding: 8px;
  background: #ffe6e6;
  border-left: 5px solid #e74c3c;
  border-radius: 6px;
}

.tti-note {
  background: #fef3f3;
  padding: 15px;
  border-radius: 8px;
  font-weight: bold;
  margin-top: 15px;
  text-align: center;
  color: #b03a2e;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>

<script>
// Simple fade-in effect when section scrolls into view
document.addEventListener("DOMContentLoaded", function() {
  const ttiSection = document.querySelector(".tti-container");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        ttiSection.style.animation = "fadeIn 1s ease-in-out";
      }
    });
  }, { threshold: 0.3 });
  observer.observe(ttiSection);
});
</script>
