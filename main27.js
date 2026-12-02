/**
 * Karma TMS Main JavaScript File
 * Consolidated logic for all pages to reduce file count.
 */

// ==========================================================================
// 1. Global Components (Header/Footer/Icons)
// ==========================================================================
class KarmaComponents {
  constructor() {
    this.headerPlaceholder = document.getElementById("navbar-placeholder");
    this.footerPlaceholder = document.getElementById("footer-placeholder");
    this.init();
  }

  async init() {
    const promises = [];

    if (this.headerPlaceholder) {
      promises.push(
        this.loadComponent("includes/header.html", this.headerPlaceholder),
      );
    }
    if (this.footerPlaceholder) {
      promises.push(
        this.loadComponent("includes/footer.html", this.footerPlaceholder),
      );
    }

    await Promise.all(promises);

    // Finalize setup
    this.setupLucide();
    this.initGlobalEffects();

    // Dispatch event for page-specific scripts that might depend on components
    document.dispatchEvent(new CustomEvent("karmaComponentsLoaded"));
  }

  async loadComponent(url, placeholder) {
    try {
      const response = await fetch(url);
      if (!response.ok)
        throw new Error(`HTTP error! status: ${response.status}`);
      const html = await response.text();
      placeholder.innerHTML = html;
    } catch (error) {
      console.error(`Could not load component from ${url}:`, error);
    }
  }

  setupLucide() {
    if (window.lucide) {
      lucide.createIcons();
    }
  }

  initGlobalEffects() {
    // Mobile menu toggle logic
    window.toggleMobileMenu = () => {
      const menu = document.getElementById("mobile-menu");
      const overlay = document.getElementById("mobile-overlay");
      if (menu && overlay) {
        menu.classList.toggle("open");
        overlay.classList.toggle("open");
      }
    };

    // Navbar scroll effect
    window.addEventListener("scroll", () => {
      const nav = document.getElementById("navbar");
      if (nav) {
        if (window.scrollY > 20) {
          nav.classList.add("scrolled");
        } else {
          nav.classList.remove("scrolled");
        }
      }
    });
  }
}

// ==========================================================================
// 2. Homepage Slider Logic
// ==========================================================================
function initHomeSlider() {
  const slides = document.querySelectorAll(".hero-slide");
  if (slides.length === 0) return;

  let currentSlide = 0;
  const indicatorsContainer = document.querySelector(".slide-indicators");

  // Create dots if they don't exist
  if (indicatorsContainer && indicatorsContainer.innerHTML === "") {
    slides.forEach((_, index) => {
      const dot = document.createElement("div");
      dot.className = `slide-dot ${index === 0 ? "active" : ""}`;
      dot.onclick = () => goToSlide(index);
      indicatorsContainer.appendChild(dot);
    });
  }

  window.updateSlide = function () {
    slides.forEach((slide, index) => {
      slide.classList.toggle("active", index === currentSlide);
    });
    document.querySelectorAll(".slide-dot").forEach((dot, index) => {
      dot.classList.toggle("active", index === currentSlide);
    });
  };

  window.moveSlide = function (direction) {
    currentSlide = (currentSlide + direction + slides.length) % slides.length;
    window.updateSlide();
  };

  window.goToSlide = function (index) {
    currentSlide = index;
    window.updateSlide();
  };

  // Auto-advance
  setInterval(() => window.moveSlide(1), 5000);
}

// ==========================================================================
// 3. Testimonials Logic
// ==========================================================================
function initTestimonials() {
  const testimonialCard = document.getElementById("testimonial-card-react");
  const thumbnailsContainer = document.querySelector(
    ".testimonial-thumbnails-react",
  );
  // Also support legacy class from index.html if needed, but prefer react style
  const dotsContainer = document.querySelector(".testimonial-dots");

  if (!testimonialCard) return;

  const testimonials = [
    {
      name: "Patricia D.",
      location: "Palm Springs, CA",
      condition: "Depression",
      rating: 5,
      quote:
        "Depression is a miserable way to deal with life on a daily basis. When the meds don't seem to do the trick, TMS therapy is a sensible addition to treatment that has helped me in the battle.",
    },
    {
      name: "Luis",
      location: "Palm Desert, CA",
      condition: "Anxiety",
      rating: 5,
      quote:
        "The comprehensive care I received at Karma TMS was exceptional. The staff made me feel comfortable and supported throughout my journey.",
    },
    {
      name: "Lucia",
      location: "Cathedral City, CA",
      condition: "PTSD",
      rating: 5,
      quote:
        "TMS therapy has given me hope again. I can finally envision a future free from the weight of my symptoms.",
    },
    {
      name: "Thomas M.",
      location: "Indian Wells, CA",
      condition: "OCD",
      rating: 5,
      quote:
        "After years of struggling, Karma TMS offered me a treatment that actually works. I'm grateful every single day.",
    },
    {
      name: "Benjamin A.",
      location: "Rancho Mirage, CA",
      condition: "Bipolar Depression",
      rating: 5,
      quote:
        "The professional approach and cutting-edge technology at Karma TMS made all the difference in my recovery journey.",
    },
    {
      name: "Nicole J.",
      location: "La Quinta, CA",
      condition: "Anxiety",
      rating: 5,
      quote:
        "I was skeptical at first, but the results speak for themselves. TMS therapy transformed my life in ways I never thought possible.",
    },
    {
      name: "Lynette I.",
      location: "TwentyNine Palms, CA",
      condition: "Depression",
      rating: 5,
      quote:
        "The compassionate team at Karma TMS guided me through every step. I finally feel like myself again after years of struggle.",
    },
  ];

  let currentTestimonial = 0;

  // Create dots
  if (dotsContainer) {
    dotsContainer.innerHTML = "";
    testimonials.forEach((_, i) => {
      const dot = document.createElement("button");
      dot.className = `testimonial-dot ${i === 0 ? "active" : ""}`;
      dot.onclick = () => window.setTestimonial(i);
      dotsContainer.appendChild(dot);
    });
  }

  // Create thumbnails
  if (thumbnailsContainer) {
    thumbnailsContainer.innerHTML = "";
    testimonials.forEach((t, i) => {
      const thumb = document.createElement("button");
      thumb.className = `testimonial-thumb-react ${i === 0 ? "active" : ""}`;
      thumb.textContent = t.name;
      thumb.onclick = () => window.setTestimonial(i);
      thumbnailsContainer.appendChild(thumb);
    });
  }

  window.updateTestimonialReact = function () {
    const t = testimonials[currentTestimonial];
    testimonialCard.style.opacity = "0";

    setTimeout(() => {
      let stars = "";
      for (let i = 0; i < t.rating; i++) {
        stars +=
          '<i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>';
      }

      testimonialCard.innerHTML = `
                <div class="testimonial-stars-react">${stars}</div>
                <blockquote class="testimonial-quote-react">"${t.quote}"</blockquote>
                <div class="testimonial-author-react">
                    <div class="testimonial-name-react">${t.name}</div>
                    <div class="testimonial-location-react">${t.location}</div>
                    <div class="testimonial-condition-react">Treatment-Resistant ${t.condition}</div>
                </div>
            `;

      if (window.lucide) lucide.createIcons();
      testimonialCard.style.opacity = "1";

      // Update thumbnails
      if (thumbnailsContainer) {
        document
          .querySelectorAll(".testimonial-thumb-react")
          .forEach((thumb, index) => {
            thumb.classList.toggle("active", index === currentTestimonial);
          });
      }

      // Update dots
      if (dotsContainer) {
        document.querySelectorAll(".testimonial-dot").forEach((dot, index) => {
          dot.classList.toggle("active", index === currentTestimonial);
        });
      }
    }, 300);
  };

  window.nextTestimonial = function () {
    currentTestimonial = (currentTestimonial + 1) % testimonials.length;
    window.updateTestimonialReact();
  };

  window.prevTestimonial = function () {
    currentTestimonial =
      (currentTestimonial - 1 + testimonials.length) % testimonials.length;
    window.updateTestimonialReact();
  };

  window.setTestimonial = function (index) {
    currentTestimonial = index;
    window.updateTestimonialReact();
  };

  // Initialize
  window.updateTestimonialReact();
}

// ==========================================================================
// 4. Team Page Logic
// ==========================================================================
function initTeamPage() {
  const teamGrid = document.getElementById("team-grid");
  if (!teamGrid) return;

  const teamMembers = [
    // ===================== Medical Staff =====================
    {
      id: "keerthy-sunder",
      name: "Keerthy Sunder M.D.",
      title: "Medical Director",
      specialization: "Integrative Psychiatry & Addiction Medicine",
      category: "medical",
      image:
        "images/team/dr-sundar-new.webp",
      bio: "Dr. Keerthy Sunder is a board-certified psychiatrist specializing in integrative approaches to mental health and addiction recovery. With over 15 years of experience, he combines traditional psychiatric methods with innovative treatments like TMS therapy.",
      credentials: [
        "M.D.",
        "Board Certified Psychiatrist",
        "Addiction Medicine Specialist",
      ],
      experience: "15+ years in Psychiatry and Addiction Medicine",
      education:
        "University of Pittsburgh School of Medicine<br>MD, Psychiatry, Neuromodulation, Women's Health, Addiction Medicine, Clinical Research<br>• Diplomate, American Board of Addiction Medicine<br>• Diplomate, American Board of Psychiatry and Neurology<br>• Diplomate, Royal College of Obs and Gynecologists, London<br>• Certified Menopause Practitioner, North American Menopause Society",
      languages: ["English", "Tamil", "Hindi"],
      location: "Palm Springs, CA",
      email: "ksunder@karmatms.com",
      phone: "(760) 123-4567",
    },
    {
      id: "yucui-chen",
      name: "Yucui Chen M.D.",
      title: "Psychiatrist",
      specialization: "Integrative Psychiatry & Addiction Medicine",
      category: "medical",
      image:
        "/assets/images/img-a1fc0e20541a.webp",
      bio: "Dr. Yucui Chen brings a holistic approach to psychiatric care, integrating Eastern and Western medical practices. She specializes in treatment-resistant depression and anxiety disorders using advanced TMS protocols.",
      credentials: ["M.D.", "Board Certified Psychiatrist", "TMS Specialist"],
      experience: "12+ years in Integrative Psychiatry",
      education: "University of California Medical School, UCLA Residency",
      languages: ["English", "Mandarin", "Cantonese"],
      location: "Palm Springs, CA",
      email: "ychen@karmatms.com",
    },
    {
      id: "lyle-forehand",
      name: "Lyle Forehand, M.D.",
      title: "Psychiatrist",
      specialization: "Psychiatry & Forensic Psychiatry",
      category: "medical",
      image: "images/team/dr-lyle-forehand.jpg",
      bio: "Dr. Forehand is a Southern California native and U.S. Army Ranger veteran with advanced training in Psychiatry and Forensic Psychiatry. He completed his medical education and fellowships through Johns Hopkins, Sheppard Pratt, and the University of Maryland, later earning certification in Advanced Clinical Psychopharmacology and a Master Psychopharmacology Certificate from the Neuroscience Education Institute. He has taught medical students and residents at several universities — including the University of Maryland, University of Rochester, and UC Riverside — and has been invited to speak at national and international conferences on a wide range of psychiatric topics. Outside of medicine, Dr. Forehand is a proud father of three and an avid tennis player who enjoys time in nature, whether at the beach, in the mountains, or exploring the desert.",
      credentials: [
        "Board Certified Psychiatrist",
        "Board Certified Forensic Psychiatry",
        "Advanced Clinical Psychopharmacology",
        "Master Psychopharmacology Certificate",
      ],
      experience: "Extensive experience in Psychiatry",
      education: "Johns Hopkins, Sheppard Pratt, University of Maryland",
      location: "Palm Springs, CA",
    },
    {
      id: "jack-zhang",
      name: "Jack Yong Zhang D.O.",
      title: "Psychiatrist",
      specialization: "Integrative Psychiatry",
      category: "medical",
      image:
        "/assets/images/img-707209ad3224.webp",
      bio: "Dr. Jack Yong Zhang combines traditional psychiatric training with integrative medicine approaches. He specializes in mood disorders, PTSD, and innovative neurostimulation techniques for treatment-resistant conditions.",
      credentials: [
        "D.O.",
        "Board Certified Psychiatrist",
        "Integrative Medicine Fellowship",
      ],
      experience: "8+ years in Integrative Psychiatry",
      education: "Nova Southeastern University, Mount Sinai Residency",
      languages: ["English", "Mandarin"],
      location: "Palm Springs, CA",
      email: "jzhang@karmatms.com",
    },
    // {
    //   id: "todd-born",
    //   name: "Todd Born ND",
    //   title: "Naturopathic Doctor",
    //   specialization: "Naturopathic Medicine",
    //   category: "medical",
    //   image:
    //     "/assets/images/img-ed0cbee49328.webp",
    //   bio: "Dr. Todd Born provides naturopathic support for mental health conditions, focusing on nutritional psychiatry, herbal medicine, and lifestyle interventions that complement conventional psychiatric treatments.",
    //   credentials: [
    //     "N.D.",
    //     "Licensed Naturopathic Doctor",
    //     "Mental Health Specialist",
    //   ],
    //   experience: "12+ years in Naturopathic Medicine",
    //   education: "Bastyr University College of Natural Health Arts & Sciences",
    //   languages: ["English"],
    //   location: "Palm Springs, CA",
    //   email: "tborn@karmatms.com",
    // },

    // {
    //   id: "raymond-chung",
    //   name: "Raymond Chung, LMFT",
    //   title: "Licensed Marriage & Family Therapist",
    //   specialization: "Complex Trauma & Anxiety",
    //   category: "medical",
    //   image: "images/team/raymond-chung.jpg",
    //   bio: "Life is full of unexpected twists, and sometimes those changes leave lasting emotional imprints. As a therapist, Raymond specializes in helping individuals navigate complex trauma — whether it stems from abuse as a child, betrayal, extramarital affairs, medical trauma, job loss, or other life-altering experiences. He also works extensively with anxiety, supporting clients through childhood anxiety, life transitions, and feelings of abandonment. His approach is rooted in Solution-Focused Brief Therapy and Cognitive Behavioral Therapy, helping clients develop actionable steps toward healing. He also incorporates Dialectical Behavioral Therapy, focusing on distress tolerance and emotional regulation to create balance in daily life.",
    //   credentials: [
    //     "LMFT",
    //     "Solution-Focused Brief Therapy",
    //     "Cognitive Behavioral Therapy",
    //     "Dialectical Behavioral Therapy",
    //   ],
    //   experience: "Specialized in Trauma & Anxiety Therapy",
    //   education: "Licensed Marriage & Family Therapist",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "bethany-minick",
    //   name: "Bethany Minick, LMFT",
    //   title: "Licensed Marriage & Family Therapist",
    //   specialization: "Trauma-Focused Therapy & Advocacy",
    //   category: "medical",
    //   image: "images/team/bethany-minick.jpeg",
    //   bio: "Bethany has been providing direct services to individuals for almost 20 years. She graduated from SDSU in 2011 and National University in 2015. She has supported individuals who experience developmental, intellectual, emotional disabilities and medical fragility. She also has experience supporting disadvantaged youth, families and couples. Bethany has experience with Client-Centered Therapy, Systems Theories, Trauma-Focused Therapy, Cognitive-Behavior Therapy and Gorman Therapy. Bethany prides on being an advocate, serving her community and tailoring unique services to each person whom she supports. It is with great joy that she is a member of the Karma Doctors team and continues to support individuals in need of mental and emotional health support.",
    //   credentials: [
    //     "LMFT",
    //     "Client-Centered Therapy",
    //     "Trauma-Focused Therapy",
    //     "Cognitive-Behavior Therapy",
    //   ],
    //   experience: "20 years of direct services",
    //   education: "SDSU, National University",
    //   location: "Palm Springs, CA",
    // },
    {
      id: "rachel-parker",
      name: "Rachel Parker, PA-C",
      title: "Physician Assistant",
      specialization: "Psychiatric Care & Medication Management",
      category: "medical",
      image: "images/team/rachel-parker.jpg",
      bio: "Rachel Parker, PA-C, brings over twenty years of clinical expertise and dedication to her patients. She graduated from Kansas State University and Wichita State University, cum laude. Rachel strives to empower adults on their health journeys and to deliver compassionate care that prioritizes shared decision-making. She offers a convenient approach to health care via virtual platforms for her patients' added convenience. Beyond professional work, she enjoys spending time with her family, Bible study, hiking, and reading. Rachel is a passionate NFL football fan and is actively involved with her beloved church family. She believes that no situation is beyond hope, that restoration is possible, even through life's most painful seasons.",
      credentials: ["PA-C", "Certified Physician Assistant"],
      experience: "20+ years of clinical expertise",
      education:
        "Kansas State University, Wichita State University (cum laude)",
      location: "Palm Springs, CA",
    },
    {
      id: "punit-patel",
      name: "Punit Patel, PA-C",
      title: "Physician Assistant",
      specialization: "Psychiatric Care",
      category: "medical",
      image: "images/team/Punit.webp",
      bio: "Punit Patel, PA-C, specializes in psychiatric care and medication management. He provides thorough evaluations and works collaboratively with patients to develop personalized treatment plans that address their unique mental health needs.",
      credentials: ["PA-C", "Psychiatric Care Specialist"],
      experience: "Experienced in Psychiatric Care",
      education: "Physician Assistant Program",
      location: "Palm Springs, CA",
    },
    {
      id: "nicole-wright",
      name: "Nicole Wright, PA-C",
      title: "Physician Assistant",
      specialization: "Psychiatric Care",
      category: "medical",
      image: "images/team/nicole.webp",
      bio: "Nicole Wright, PA-C, is a dedicated Physician Assistant providing psychiatric care and medication management at Karma Doctors & Associates.",
      credentials: ["PA-C"],
      experience: "Experienced in Psychiatric Care",
      education: "Physician Assistant Program",
      location: "Palm Springs, CA",
    },
    // {
    //   id: "kenneth-granados",
    //   name: "Kenneth Granados, PA-C",
    //   title: "Physician Assistant",
    //   specialization: "Psychiatric Care",
    //   category: "medical",
    //   image: "",
    //   bio: "Kenneth Granados, PA-C, is a committed Physician Assistant providing psychiatric care and support at Karma Doctors & Associates.",
    //   credentials: ["PA-C"],
    //   experience: "Experienced in Psychiatric Care",
    //   education: "Physician Assistant Program",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "emily-luu",
    //   name: "Emily Luu, PA-C",
    //   title: "Physician Assistant",
    //   specialization: "Medication Management & Neuroscience",
    //   category: "medical",
    //   image: "images/team/emily-luu.jpg",
    //   bio: "Emily Luu is a first-generation immigrant whose family's experience navigating health and well-being through hardship inspired her to pursue a career in healthcare. She focuses on medication management for conditions such as anxiety, depression, and trauma-related disorders. Her approach is collaborative and patient-centered — she works with each individual to develop treatment plans that are both effective and realistic for daily life, with an emphasis on education and shared decision-making so patients feel informed, empowered, and supported. She earned her degrees in Neuroscience and Biological Sciences from the University of Southern California and completed her Physician Assistant training, along with a Master of Public Health, at Touro University California.",
    //   credentials: ["PA-C", "Master of Public Health", "Neuroscience"],
    //   experience: "Specialized in Medication Management",
    //   education:
    //     "USC (Neuroscience & Biological Sciences), Touro University California (PA & MPH)",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "shivali-dave",
    //   name: "Shivali Dave, PA-C",
    //   title: "Physician Assistant",
    //   specialization: "Psychiatric Care",
    //   category: "medical",
    //   image: "",
    //   bio: "Shivali Dave, PA-C, is a dedicated Physician Assistant providing psychiatric care and medication management at Karma Doctors & Associates.",
    //   credentials: ["PA-C"],
    //   experience: "Experienced in Psychiatric Care",
    //   education: "Physician Assistant Program",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "tina-huff",
    //   name: "Tina Huff, PMHNP-BC",
    //   title: "Psychiatric Mental Health Nurse Practitioner",
    //   specialization: "Psychiatric Mental Health",
    //   category: "medical",
    //   image: "",
    //   bio: "Tina Huff, PMHNP-BC, is a board-certified Psychiatric Mental Health Nurse Practitioner dedicated to providing compassionate mental health care at Karma Doctors & Associates.",
    //   credentials: ["PMHNP-BC"],
    //   experience: "Experienced in Psychiatric Mental Health",
    //   education: "Psychiatric Mental Health NP Program",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "tracy-mason",
    //   name: "Tracy Mason, PMHNP-BC",
    //   title: "Psychiatric Mental Health Nurse Practitioner",
    //   specialization: "Psychiatric Mental Health",
    //   category: "medical",
    //   image: "",
    //   bio: "Tracy Mason, PMHNP-BC, is a board-certified Psychiatric Mental Health Nurse Practitioner providing dedicated mental health support at Karma Doctors & Associates.",
    //   credentials: ["PMHNP-BC"],
    //   experience: "Experienced in Psychiatric Mental Health",
    //   education: "Psychiatric Mental Health NP Program",
    //   location: "Palm Springs, CA",
    // },
    // {
    //   id: "giovanni-birrueta",
    //   name: "Giovanni Birrueta, PMHNP-BC",
    //   title: "Psychiatric Mental Health Nurse Practitioner",
    //   specialization: "Psychiatric Treatment & Medication Management",
    //   category: "medical",
    //   image: "images/team/giovanni-birrueta.jpg",
    //   bio: "Giovanni Birrueta, PMHNP-BC, is a psychiatric mental health nurse practitioner who completed their training at Azusa Pacific University. He earned his bachelor's from the University of California San Diego and a master's from Azusa Pacific University. He has three years of inpatient psychiatry experience at Loma Linda Behavioral Medicine Center. Before nursing, he worked in research and later served as a clinical instructor for mental health nursing, shaping future healthcare professionals. Passionate about mental health and holistic care, Giovanni specializes in psychiatric treatment and medication management, providing compassionate, patient-centered care. In his spare time, he enjoys cooking, reading, and spending time with his family.",
    //   credentials: [
    //     "PMHNP-BC",
    //     "Inpatient Psychiatry Experience",
    //     "Clinical Instructor",
    //   ],
    //   experience: "3+ years inpatient psychiatry at Loma Linda BMC",
    //   education: "UC San Diego (BS), Azusa Pacific University (MS)",
    //   location: "Palm Springs, CA",
    // },
    // ===================== TMS Technologists =====================
    {
      id: "mark-odron",
      name: "Mark Odron, MD",
      title: "TMS Technologist",
      specialization: "Interventional Psychiatry & Neuromodulation",
      category: "administrative",
      image: "images/team/mark-odron.jpg",
      bio: "Mark Odron, MD, is a graduate of Far Eastern University - Nicanor Reyes Medical Foundation. He is currently pursuing clinical experience in interventional psychiatry, with a focus on non-invasive and EEG-guided brain stimulation therapies. His work is centered on clinical research in psychiatric disorders, particularly the application of neuromodulation techniques such as rTMS, PrTMS, rPMS, and tPBM. He is actively preparing for residency training in psychiatry, with the goal of integrating neuroscience-driven approaches into clinical practice.",
      credentials: [
        "MD",
        "Neuromodulation Research",
        "EEG-Guided Brain Stimulation",
      ],
      experience: "Clinical research in neuromodulation",
      education: "Far Eastern University - Nicanor Reyes Medical Foundation",
      location: "Palm Springs, CA",
    },
    {
      id: "jossie-avalos",
      name: "Jossie Avalos, LVN",
      title: "TMS Technologist",
      specialization: "Mental Health & Psychiatric Care",
      category: "administrative",
      image: "images/team/jossie-avalos.jpeg",
      bio: "Jossie Avalos is a Licensed Vocational Nurse since 2016 with a strong background in mental health and psychiatric care. She holds an AA in Liberal Arts: Math & Science. A dedicated mom of two who values quality time with family.",
      credentials: ["LVN", "AA in Liberal Arts: Math & Science"],
      experience: "Licensed Vocational Nurse since 2016",
      education: "AA in Liberal Arts: Math & Science",
      location: "Palm Springs, CA",
    },
    {
      id: "brianna-dela-cruz",
      name: "Brianna Dela Cruz",
      title: "TMS Technologist",
      specialization: "Healthcare Administration & Neurotechnology",
      category: "administrative",
      image: "images/team/brianna-dela-cruz.jpg",
      bio: "Brianna Dela Cruz graduated from California State University, Long Beach with a degree in Healthcare Administration. She currently works as a Neurotechnologist at Karma TMS. She is also on the pre-Physician Assistant track, working toward advancing her career in patient care and clinical practice. In her free time, she enjoys exercising, reading, and spending time with her family.",
      credentials: ["BS Healthcare Administration", "Pre-PA Track"],
      experience: "Neurotechnologist at Karma TMS",
      education:
        "California State University, Long Beach (Healthcare Administration)",
      location: "Palm Springs, CA",
    },
    {
      id: "vipul-reddy",
      name: "Vipul Reddy",
      title: "TMS Technologist",
      specialization: "TMS Therapy & Patient Care",
      category: "administrative",
      image: "images/team/Vipul.webp",
      bio: "Vipul Reddy is a dedicated TMS technologist with a strong passion for mental health care and patient well-being. He works closely with patients to ensure treatments are delivered safely, comfortably, and effectively, while providing support throughout their journey. He is currently pursuing medical school, with the goal of expanding his ability to serve patients and contribute more broadly to the field of medicine. His experience in TMS has deepened his interest in neuroscience and reinforced his commitment to compassionate, patient-centered care.",
      credentials: ["TMS Technologist", "Pre-Medical Student"],
      experience: "TMS Technologist at Karma TMS",
      education: "Currently pursuing Medical School",
      location: "Palm Springs, CA",
    },
    {
      id: "casey-phillips",
      name: "Casey Phillips",
      title: "TMS Technologist",
      specialization: "TMS Therapy & Patient Support",
      category: "administrative",
      image: "images/team/casey-phillips.jpg",
      bio: "Originally from South Carolina, Casey served eight years in the United States Marine Corps before transitioning into the medical field. Since November 2025, he has worked as a Technologist at Karma TMS Clinic, where he focuses on providing steady, dependable care and supporting patients through their treatment journey.",
      credentials: ["U.S. Marine Corps Veteran", "TMS Technologist"],
      experience: "8 years USMC, TMS Technologist since 2025",
      education: "United States Marine Corps",
      location: "Palm Springs, CA",
    },
    // ===================== Administrative Staff =====================
    {
      id: "joshua-smith",
      name: "Joshua Smith",
      title: "Practice Director",
      specialization: "Practice Director",
      category: "administrative",
      image:
        "/assets/images/img-34fb10c2d24d.png",
      bio: "Joshua Smith manages day-to-day practice operations, patient scheduling, and staff coordination. His attention to detail and commitment to patient care excellence ensures smooth clinic operations and positive patient experiences.",
      credentials: [
        "Healthcare Administration Certificate",
        "Practice Management Specialist",
      ],
      experience: "8+ years in Practice Management",
      education: "California State University",
      languages: ["English", "Spanish"],
      location: "Palm Springs, CA",
      email: "jsmith@karmatms.com",
    },
    {
      id: "charles",
      name: "Charles Vigilia",
      title: "Clinical Director",
      specialization: "TMS Technology & Patient Care",
      category: "administrative",
      image:
        "/assets/images/img-a0fc54c91d3b.jpg",
      bio: "Charles Vigilia specializes in TMS therapy delivery and patient support throughout treatment. His technical expertise and compassionate care approach ensure patients receive optimal TMS treatments in a comfortable environment.",
      credentials: [
        "TMS Technician Certified",
        "Neurostimulation Specialist",
        "Patient Care Certified",
      ],
      experience: "5+ years in TMS Technology",
      education: "Desert Regional Medical Center Training Program",
      languages: ["English", "Spanish"],
      location: "Palm Springs, CA",
      email: "cvigilia@karmatms.com",
    },
    {
      id: "amber",
      name: "Amber Martin",
      title: "TMS Technologist",
      specialization: "TMS Technology & Patient Care",
      category: "administrative",
      image: "images/team/Amber Martin.jpg",
      bio: "With a deep-rooted passion for patient care and advocacy with over a decade of healthcare experience, Amber is a certified TMS Technician with two years of specialized experience, currently serving patients at the Karma TMS Palm Springs office. Holding a Bachelor’s degree in Diagnostic Medical Sonography and Healthcare Management, she began her medical career in 2013, eventually running her own 3D ultrasound clinic where she cultivated connective experiences for growing families. Today, as she completes prerequisites and gathers clinical hours for her CASPA application toward a Physician Assistant program with hopes to specialize in psychiatry, Amber brings an intuitive, highly customized approach to her patients. She champions Transcranial Magnetic Stimulation (TMS) as a tried and true treatment that addresses many different mental health issues at their root by creating new neural pathways. With a great eye for detail, she is widely known as the glue that holds the office together, ensuring a seamless and welcoming environment for everyone who walks through the door. Deeply empathetic and compassionate, Amber sees the potential in everyone. She considers it a true privilege to offer a supportive hand, a listening ear, or insightful advice to guide patients through their hardest moments and toward becoming their best selves.",
      credentials: [
        "TMS Technician Certified",
        "Neurostimulation Specialist",
        "Patient Care Certified",
      ],
      experience: "5+ years in TMS Technology",
      education: "Desert Regional Medical Center Training Program",
      languages: ["English", "Spanish"],
      location: "Palm Springs, CA",
      email: "amber@karmatms.com",
    },
  ];

  let activeFilter = "all";
  const filtersGrid = document.getElementById("filters-grid");
  const noResults = document.getElementById("no-results");

  // Make functions global for inline button calls if needed, or attach events
  // For cleaner code, we attach events where possible, but `openTeamModal` needs to be global
  window.openTeamModal = function (memberId) {
    const member = teamMembers.find((m) => m.id === memberId);
    if (!member) return;

    const modal = document.getElementById("team-modal");
    const modalContent = document.getElementById("modal-content-area");
    const gradientClass =
      member.category === "medical"
        ? "bg-gradient-medical"
        : "bg-gradient-administrative";

    const modalImageHtml = member.image
      ? `<img src="${member.image}" alt="${member.name}" class="modal-profile-img">`
      : `<div class="modal-profile-img member-image-placeholder" style="display:flex;align-items:center;justify-content:center;background:#f3f4f6;"><i data-lucide="user" class="w-16 h-16 text-gray-400"></i></div>`;

    modalContent.innerHTML = `
            <div class="modal-header-custom">
                <div class="modal-image-wrapper">
                    ${modalImageHtml}
                </div>
                <div class="modal-title-area">
                    <h2 class="modal-name" style="color:var(--text-main);">${member.name}</h2>
                    <p class="modal-role">${member.title}</p>
                    <div style="display:inline-flex;" class="member-specialization ${gradientClass}">${member.specialization}</div>
                </div>
            </div>
            <div class="modal-body-custom">
                <div class="modal-section">
                    <h3 class="modal-section-title">About</h3>
                    <p class="modal-bio">${member.bio}</p>
                </div>
                <div class="modal-grid">
                    ${member.experience
        ? `
                    <div class="modal-info-item">
                        <div class="modal-label"><i data-lucide="calendar"></i> Experience</div>
                        <div class="modal-value">${member.experience}</div>
                    </div>`
        : ""
      }
                    
                    ${member.location
        ? `
                    <div class="modal-info-item">
                        <div class="modal-label"><i data-lucide="map-pin"></i> Location</div>
                        <div class="modal-value">${member.location}</div>
                    </div>`
        : ""
      }

                    ${member.education
        ? `
                    <div class="modal-info-item full-width">
                        <div class="modal-label">Education</div>
                        <div class="modal-value">${member.education}</div>
                    </div>`
        : ""
      }

                    ${member.credentials && member.credentials.length > 0
        ? `
                    <div class="modal-info-item full-width">
                        <div class="modal-label">Credentials</div>
                        <div class="modal-credentials-wrap">
                            ${member.credentials.map((c) => `<span class="credential-tag" style="background:rgba(87,38,112,0.1); border:none;">${c}</span>`).join("")}
                        </div>
                    </div>`
        : ""
      }
                </div>
            </div>
        `;
    modal.classList.add("open");
    document.body.style.overflow = "hidden";
    if (window.lucide) window.lucide.createIcons();
  };

  window.closeTeamModal = function () {
    const modal = document.getElementById("team-modal");
    if (modal) modal.classList.remove("open");
    document.body.style.overflow = "";
  };

  // Close outside click
  window.onclick = function (event) {
    const modal = document.getElementById("team-modal");
    if (event.target === modal) {
      window.closeTeamModal();
    }
  };

  function renderFilters() {
    if (!filtersGrid) return;
    filtersGrid.innerHTML = "";

    const filtersConfig = [
      {
        key: "all",
        label: "All Team",
        icon: "users",
        get count() {
          return teamMembers.length;
        },
      },
      {
        key: "medical",
        label: "Providers",
        icon: "stethoscope",
        get count() {
          return teamMembers.filter((m) => m.category === "medical").length;
        },
      },
      {
        key: "administrative",
        label: "TMS Technologists",
        icon: "zap",
        get count() {
          return teamMembers.filter((m) => m.category === "administrative")
            .length;
        },
      },
    ];

    filtersConfig.forEach((filter) => {
      const btn = document.createElement("button");
      const isActive = activeFilter === filter.key;
      btn.className = `team-filter-btn group ${isActive ? "active" : ""}`;
      btn.dataset.key = filter.key;

      let gradientClass = "";
      if (filter.key === "all") gradientClass = "from-indigo-500 to-purple-600";
      else if (filter.key === "medical")
        gradientClass = "from-blue-500 to-purple-600";
      else if (filter.key === "administrative")
        gradientClass = "from-green-500 to-teal-600";

      btn.onclick = () => {
        activeFilter = filter.key;
        renderFilters();
        renderTeam();
      };

      const countText = `${filter.count} member${filter.count !== 1 ? "s" : ""}`;
      const badgeStyle = isActive
        ? "background: rgba(255,255,255,0.2); color: white;"
        : "background: #f3f4f6; color: #111827;";

      btn.innerHTML = `
                <div class="absolute inset-0 rounded-lg bg-gradient-to-r ${gradientClass} opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="relative flex items-center gap-3 w-full">
                    <i data-lucide="${filter.icon}" class="filter-icon"></i>
                    <div class="filter-text-group">
                        <span class="filter-label">${filter.label}</span>
                        <span class="filter-subtext">${countText}</span>
                    </div>
                    <span class="filter-badge" style="${badgeStyle}">${filter.count}</span>
                </div>
            `;
      filtersGrid.appendChild(btn);
    });
    if (window.lucide) window.lucide.createIcons();
  }

  function renderTeam() {
    if (!teamGrid) return;
    teamGrid.innerHTML = "";
    const filtered =
      activeFilter === "all"
        ? teamMembers
        : teamMembers.filter((m) => m.category === activeFilter);

    if (filtered.length === 0) {
      noResults.classList.remove("hidden");
    } else {
      noResults.classList.add("hidden");
      filtered.forEach((member, index) => {
        teamGrid.appendChild(createMemberCard(member, index));
      });
    }
    if (window.lucide) window.lucide.createIcons();
  }

  function createMemberCard(member, index) {
    const card = document.createElement("div");
    card.className = "team-member-card group fade-in-up";
    card.style.animationDelay = `${index * 0.1}s`;

    const categoryIcon = member.category === "medical" ? "stethoscope" : "user";
    const gradientClass =
      member.category === "medical"
        ? "bg-gradient-medical"
        : "bg-gradient-administrative";
    const shouldTruncate = member.bio.length > 150;
    const credentialsHtml = member.credentials
      .slice(0, 2)
      .map((c) => `<span class="credential-tag">${c}</span>`)
      .join("");
    const moreCredentials =
      member.credentials.length > 2
        ? `<span class="credential-more">+${member.credentials.length - 2} more</span>`
        : "";

    const imageHtml = member.image
      ? `<img src="${member.image}" alt="${member.name}" class="member-image">`
      : `<div class="member-image member-image-placeholder"><i data-lucide="user" class="w-16 h-16 text-gray-400"></i></div>`;

    card.innerHTML = `
            <div class="member-image-wrapper">
                ${imageHtml}
                <div class="member-overlay"></div>
                <div class="category-badge-icon ${gradientClass}"><i data-lucide="${categoryIcon}" class="w-4 h-4"></i></div>
                <div class="member-info-overlay"><h3 class="member-name">${member.name}</h3><p class="member-title">${member.title}</p></div>
            </div>
            <div class="member-content">
                <div class="member-specialization ${gradientClass}">${member.specialization}</div>
                <div class="member-bio-preview">${member.bio}</div>
                ${shouldTruncate ? `<button onclick="openTeamModal('${member.id}')" class="read-more-link">Read more →</button>` : ""}
                <div class="member-footer">
                    <div class="info-row"><i data-lucide="calendar" class="w-3.5 h-3.5"></i><span>${member.experience}</span></div>
                    <div class="info-row"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i><span>${member.location}</span></div>
                    <div class="credentials-wrap">${credentialsHtml}${moreCredentials}</div>
                </div>
            </div>
        `;
    return card;
  }

  renderFilters();
  renderTeam();
}

// ==========================================================================
// 5. TMS Therapy Page Logic
// ==========================================================================
function initTMSTherapyPage() {
  const indicationsGrid = document.getElementById("indications-grid");
  if (!indicationsGrid) return; // Exit if not on TMS Therapy page

  const fdaIndications = [
    {
      condition: "Major Depressive Disorder",
      year: "2008",
      success: "73%",
      icon: "brain",
      description:
        "Treatment-resistant depression after 1+ medication failures",
    },
    {
      condition: "Obsessive Compulsive Disorder",
      year: "2018",
      success: "68%",
      icon: "trending-up",
      description:
        "For patients who haven't responded to traditional treatments",
    },
    {
      condition: "Migraine Headaches",
      year: "2013",
      success: "65%",
      icon: "headphones",
      description: "Acute treatment with or without aura",
    },
    {
      condition: "Smoking Cessation",
      year: "2020",
      success: "61%",
      icon: "shield",
      description: "Short-term treatment for smoking cessation aid",
    },
  ];

  const sessionSteps = [
    {
      step: 1,
      title: "Brain Mapping",
      duration: "45 minutes",
      description:
        "Precise targeting using advanced qEEG technology to map your unique brain patterns and identify optimal stimulation sites.",
      icon: "brain",
      details: [
        "qEEG brain mapping session",
        "Personalized treatment planning",
        "Motor threshold determination",
        "Coil positioning calibration",
      ],
    },
    {
      step: 2,
      title: "TMS Treatment",
      duration: "20 minutes",
      description:
        "Non-invasive magnetic pulses delivered to specific brain regions while you relax comfortably in our treatment chair.",
      icon: "star",
      details: [
        "Comfortable reclining position",
        "Magnetic coil positioning",
        "Gentle magnetic pulses",
        "Monitor vitals and comfort",
      ],
    },
    {
      step: 3,
      title: "Progress Tracking",
      duration: "10 minutes",
      description:
        "Regular assessments to monitor your improvement and adjust treatment protocols for optimal results.",
      icon: "trending-up",
      details: [
        "Mood assessment scales",
        "Side effect monitoring",
        "Treatment plan adjustments",
        "Progress documentation",
      ],
    },
  ];

  const safetyFAQs = [
    {
      question: "Is TMS therapy safe?",
      answer:
        "Yes, TMS is FDA-cleared and has been used safely since 2008. The most common side effect is mild scalp discomfort during treatment, which typically diminishes over time. Unlike medications, TMS has no systemic side effects and doesn't affect memory or cognition.",
    },
    {
      question: "Who is not eligible for TMS?",
      answer:
        "Patients with metallic implants near the head (like cochlear implants, deep brain stimulators, or aneurysm clips), those with a history of seizures, or patients taking medications that lower seizure threshold may not be candidates. A thorough screening ensures safety.",
    },
    {
      question: "What does TMS feel like?",
      answer:
        "Most patients describe TMS as a light tapping sensation on the scalp, similar to a woodpecker. The magnetic pulses may initially feel unusual, but patients typically adjust within the first few sessions. You remain fully awake and alert throughout treatment.",
    },
    {
      question: "How long do results last?",
      answer:
        "Clinical studies show that 68% of patients maintain their improvement at 6 months, and 45% remain in remission at 12 months. Many patients benefit from maintenance sessions to sustain their improvement long-term.",
    },
    {
      question: "Can I drive after TMS treatment?",
      answer:
        "Yes, you can drive immediately after TMS treatment. Unlike ECT, TMS doesn't affect memory, cognition, or consciousness. Most patients return to work or daily activities right after their session.",
    },
    {
      question: "Does insurance cover TMS?",
      answer:
        "Most major insurance plans, including Medicare, cover TMS therapy for treatment-resistant depression. Our insurance specialists will verify your coverage and handle pre-authorization to minimize out-of-pocket costs.",
    },
  ];

  // Render FDA Indications
  fdaIndications.forEach((item, index) => {
    const card = document.createElement("div");
    card.className = "tms-indication-card group fade-in-up";
    card.style.animationDelay = `${index * 0.1}s`;

    card.innerHTML = `
            <div class="text-center mb-4">
                <div class="tms-icon-wrapper group-hover:scale-110">
                    <i data-lucide="${item.icon}"></i>
                </div>
                <h3 class="text-lg font-semibold mb-2 text-gray-900">${item.condition}</h3>
                <div class="flex justify-center items-center gap-2 text-sm flex-wrap">
                    <span class="badge-gray">FDA ${item.year}</span>
                    <span class="badge-green">${item.success} Success</span>
                </div>
            </div>
            <div class="text-gray-600 text-center text-sm flex-grow">
                <p>${item.description}</p>
            </div>
        `;
    indicationsGrid.appendChild(card);
  });

  // Render Steps
  const stepsContainer = document.getElementById("steps-container");
  if (stepsContainer) {
    sessionSteps.forEach((step, index) => {
      const isReverse = index % 2 === 1;
      const stepRow = document.createElement("div");
      stepRow.className = `flex flex-col lg:flex-row items-center gap-8 fade-in-up ${isReverse ? "lg:flex-row-reverse" : ""}`;

      stepRow.innerHTML = `
                <div class="lg:w-1/2 w-full">
                    <div class="tms-step-card">
                        <div class="flex items-center mb-6">
                            <div class="tms-step-number">
                                ${step.step}
                            </div>
                            <div class="text-primary mr-4">
                                <i data-lucide="${step.icon}" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">${step.title}</h3>
                                <span class="inline-flex items-center badge-blue mt-1">
                                    <i data-lucide="clock" class="w-3 h-3 mr-1"></i>
                                    ${step.duration}
                                </span>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 text-lg">${step.description}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            ${step.details.map((detail) => `<div class="flex items-center"><i data-lucide="check-circle" class="w-5 h-5 text-green-600 mr-2 flex-shrink-0"></i><span class="text-gray-700 text-sm">${detail}</span></div>`).join("")}
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full flex justify-center">
                    <div class="relative">
                        <div class="tms-step-icon-large">
                             <i data-lucide="${step.icon}" class="w-16 h-16"></i>
                        </div>
                    </div>
                </div>
            `;
      stepsContainer.appendChild(stepRow);
    });
  }

  // Render FAQs
  const faqContainer = document.getElementById("faq-container");
  if (faqContainer) {
    safetyFAQs.forEach((faq, index) => {
      const faqItem = document.createElement("div");
      faqItem.className = "tms-faq-item fade-in-up";
      faqItem.style.animationDelay = `${index * 0.1}s`;

      faqItem.innerHTML = `
                <button class="tms-faq-trigger faq-trigger">
                    <span class="pr-4">${faq.question}</span>
                    <i data-lucide="chevron-down" class="w-5 h-5 text-primary transition-transform duration-200 faq-icon"></i>
                </button>
                <div class="tms-faq-content faq-content">
                    <div class="tms-faq-inner">
                        <div class="tms-faq-answer-border">
                            ${faq.answer}
                        </div>
                    </div>
                </div>
            `;

      const trigger = faqItem.querySelector(".faq-trigger");
      const content = faqItem.querySelector(".faq-content");
      const icon = faqItem.querySelector(".faq-icon");

      trigger.onclick = () => {
        const isOpen =
          content.style.height !== "" && content.style.height !== "0px";
        // Close others
        document.querySelectorAll(".tms-faq-content").forEach((c) => {
          c.style.height = "0px";
        });
        document.querySelectorAll(".faq-icon").forEach((i) => {
          i.classList.remove("rotate-180");
        });

        if (!isOpen) {
          content.style.height = content.scrollHeight + "px";
          icon.classList.add("rotate-180");
        } else {
          icon.classList.remove("rotate-180");
        }
      };
      faqContainer.appendChild(faqItem);
    });
  }

  if (window.lucide) window.lucide.createIcons();
}

function initPrTMSTherapyPage() {
  // Only proceed if we are on the prTMS page (check for FAQ container)
  const faqContainer = document.getElementById("prtms-faq-container");
  if (!faqContainer) return;

  const prtmsFAQs = [
    {
      question: "How is prTMS different from standard TMS?",
      answer:
        "Standard TMS uses a fixed frequency (usually 10Hz) for all patients. prTMS personalizes the frequency and location of stimulation based on your individual EEG brain map, potentially leading to more targeted results.",
    },
    {
      question: "Is perosnalized TMS covered by insurance?",
      answer:
        "Coverage varies. Standard TMS for depression is widely covered, but the personalized 'off-label' protocols of prTMS may often be an out-of-pocket expense. We provide detailed superbills for potential reimbursement.",
    },
    {
      question: "Does it hurt?",
      answer:
        "Like standard TMS, prTMS is generally well-tolerated. You may feel a tapping sensation on your scalp. Side effects are typically mild and transient, such as a slight headache.",
    },
    {
      question: "How many sessions will I need?",
      answer:
        "A typical course matches standard TMS (approx. 36 sessions), but because we adjust based on weekly EEGs, the exact number can be tailored to your progress and goals.",
    },
  ];

  // Render FAQs
  prtmsFAQs.forEach((faq, index) => {
    const faqItem = document.createElement("div");
    faqItem.className = "tms-faq-item"; // Reuse existing styles

    faqItem.innerHTML = `
            <button class="tms-faq-trigger faq-trigger">
                <span class="pr-4 font-semibold text-[#1f2937]">${faq.question}</span>
                <i data-lucide="chevron-down" class="w-5 h-5 text-[#8b5cf6] transition-transform duration-200 faq-icon"></i>
            </button>
            <div class="tms-faq-content faq-content">
                <div class="tms-faq-inner text-gray-600">
                    <div class="tms-faq-answer-border border-l-2 border-[#8b5cf6] pl-4">
                        ${faq.answer}
                    </div>
                </div>
            </div>
        `;

    const trigger = faqItem.querySelector(".faq-trigger");
    const content = faqItem.querySelector(".faq-content");
    const icon = faqItem.querySelector(".faq-icon");

    trigger.onclick = () => {
      const isOpen =
        content.style.height !== "" && content.style.height !== "0px";
      // Close others
      document.querySelectorAll(".tms-faq-content").forEach((c) => {
        c.style.height = "0px";
      });
      document.querySelectorAll(".faq-icon").forEach((i) => {
        i.classList.remove("rotate-180");
      });

      if (!isOpen) {
        content.style.height = content.scrollHeight + "px";
        icon.classList.add("rotate-180");
      } else {
        icon.classList.remove("rotate-180");
      }
    };
    faqContainer.appendChild(faqItem);
  });

  if (window.lucide) window.lucide.createIcons();
}

// ==========================================================================
// 6. Initialization
// ==========================================================================
document.addEventListener("DOMContentLoaded", () => {
  // 1. Initialize Components
  window.karmaComponents = new KarmaComponents();

  // 2. Initialize Page-Specific Logic
  initHomeSlider();
  initTestimonials();
  initTeamPage();
  initTMSTherapyPage();
  initPrTMSTherapyPage(); // Initialize prTMS page
  // Note: initBlogPage() is called from the routing block below
});

// ==========================================================================
// 7. About Page Logic (Tabs)
// ==========================================================================
window.openTab = function (tabId) {
  // Remove active class from all buttons and panes
  document
    .querySelectorAll(".tab-btn")
    .forEach((btn) => btn.classList.remove("active"));
  document
    .querySelectorAll(".tab-pane")
    .forEach((pane) => pane.classList.remove("active"));

  // Find the button that triggered this call.
  // Since we are calling from onclick="openTab('id')", event.currentTarget should work if called from event handler.
  // However, to be safe if called programmatically, we might need a reference.
  // But specific to this implementation where it's specific buttons:
  if (event && event.currentTarget) {
    event.currentTarget.classList.add("active");
  } else {
    // Fallback or if called without event context (rare here)
    // Try to find the button that targets this tabId? Not strictly necessary for this simple requirement.
  }

  const tab = document.getElementById(tabId);
  if (tab) tab.classList.add("active");
};

// ==========================================================================
// 8. Blog Page Logic
// ==========================================================================
function initBlogPage() {
  const blogGrid = document.getElementById("blog-grid");
  const tabsContainer = document.getElementById("blog-tabs");
  const loader = document.getElementById("blog-loader");
  const loadMoreContainer = document.getElementById("blog-load-more-container");
  const endMessage = document.getElementById("blog-end-message");
  const noResults = document.getElementById("blog-no-results");

  if (!blogGrid || !tabsContainer) return;

  // Data
  const blogCategories = [
    { id: "all", label: "All Posts" },
    { id: "tms-therapy", label: "TMS Therapy" },
    { id: "mental-health", label: "Mental Health" },
    { id: "research", label: "Research" },
    { id: "patient-stories", label: "Patient Stories" },
    { id: "wellness", label: "Wellness Tips" },
  ];

  // State
  let activeCategory = "all";
  let currentPage = 1;
  const POSTS_PER_PAGE = 9;
  let filteredPostsCache = [];
  let allBlogPosts = []; // Initialize empty array

  // State
  // (Variables already declared above)

  // Initialization
  function init() {
    // Embed blog data for local testing/fallback
    // COMPLETE LIST from blog-posts.json
    const localBlogData = [
      {
        id: 73,
        title: "Does Medicare Cover TMS Therapy?",
        excerpt:
          "Medicare Part B covers TMS for depression when criteria are met. What you may pay, what Medicare Advantage needs, and how we check your benefits.",
        category: "insurance",
        author: "Karma TMS Team",
        date: "December 3, 2026",
        readTime: "8 min read",
        image: "images/blog/is-tms-therapy-covered-by-insurance-intro.png",
        featured: false,
        url: "/does-medicare-cover-tms-therapy",
      },
      {
        id: 72,
        title: "TMS vs. ECT: How the Two Treatments Compare",
        excerpt:
          "How TMS and ECT work, what each involves, memory effects, recovery and who each suits, so you can talk it through with a psychiatrist.",
        category: "tms-therapy",
        author: "Karma TMS Team",
        date: "December 3, 2026",
        readTime: "8 min read",
        image: "images/blog/is-tms-shock-therapy-banner.png",
        featured: false,
        url: "/tms-vs-ect",
      },
      {
        id: 71,
        title: "What to Expect During TMS Therapy",
        excerpt:
          "From the first call and evaluation to mapping, daily sessions, side effects and what comes after your course, step by step.",
        category: "tms-therapy",
        author: "Karma TMS Team",
        date: "December 3, 2026",
        readTime: "6 min read",
        image: "assets/images/img-0ab12df02fae.webp",
        featured: false,
        url: "/what-to-expect-tms-therapy",
      },
      {
        id: 70,
        title: "TMS Therapy for Seniors and Older Adults",
        excerpt:
          "Depression is not a normal part of aging. How TMS treats it without new pills or anesthesia, safety checks for older adults, and Medicare.",
        category: "depression",
        author: "Karma TMS Team",
        date: "December 3, 2026",
        readTime: "8 min read",
        image: "assets/images/img-40bc88067423.jpg",
        featured: false,
        url: "/tms-therapy-for-seniors",
      },
      {
        id: 69,
        title: "TMS for Anxious Depression",
        excerpt:
          "When depression comes with heavy anxiety: what TMS is FDA-cleared for, what is off-label, and how we evaluate you.",
        category: "tms-therapy",
        author: "Karma TMS Team",
        date: "December 3, 2026",
        readTime: "6 min read",
        image: "images/blog/does-tms-therapy-work-for-anxiety-intro.png",
        featured: false,
        url: "/tms-for-anxious-depression",
      },
      {
        id: 68,
        title: "Is PTSD Considered a Disability? What You Need to Know",
        excerpt:
          "Is PTSD considered a disability? Learn how Social Security, the VA, and the ADA evaluate PTSD, what evidence strengthens a claim, and where to find PTSD care in Palm Springs, Rancho Mirage, and 29 Palms.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "November 16, 2026",
        readTime: "10 min read",
        image: "images/blog/is-ptsd-considered-a-disability-thumb.jpg",
        featured: false,
        url: "/is-ptsd-considered-a-disability",
      },
      {
        id: 67,
        title: "Does IEHP Cover TMS Therapy? What Patients Should Know",
        excerpt:
          "Wondering if IEHP covers TMS therapy? Learn about Inland Empire Health Plan's TMS coverage criteria, prior authorization requirements, and how Karma TMS guides you through every step.",
        category: "insurance",
        author: "Dr. Keerthy Sunder",
        date: "November 12, 2026",
        readTime: "10 min read",
        image: "images/blog/does-iehp-cover-tms-therapy-thumb.jpg",
        featured: false,
        url: "/does-iehp-cover-tms-therapy",
      },
      {
        id: 66,
        title: "Does PTSD Cause Memory Loss? What to Know",
        excerpt:
          "Learn how PTSD may affect memory, why trauma creates cognitive gaps, and explore advanced treatment options with Karma TMS in Palm Springs, Rancho Mirage, and 29 Palms.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "October 19, 2026",
        readTime: "11 min read",
        image: "images/blog/does-ptsd-cause-memory-loss-thumb.jpg",
        featured: false,
        url: "/does-ptsd-cause-memory-loss",
      },
      {
        id: 65,
        title: "How Safe Is TMS for Depression Treatment? Risks & Benefits",
        excerpt:
          "Learn how safe TMS therapy is for depression, including its benefits, side effects, and potential risks. Discover what to expect at Karma TMS.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "October 13, 2026",
        readTime: "11 min read",
        image: "images/blog/how-safe-is-tms-for-depression-treatment-thumb.jpg",
        featured: false,
        url: "/how-safe-is-tms-for-depression-treatment",
      },
      {
        id: 64,
        title: "How Long Does TMS Therapy Last? Treatment Timeline",
        excerpt:
          "Learn how long TMS therapy lasts, including treatment sessions, duration, and what to expect from TMS therapy at Karma TMS in Palm Springs.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "September 24, 2026",
        readTime: "10 min read",
        image: "images/blog/how-long-does-tms-therapy-last-thumb.jpg",
        featured: false,
        url: "/how-long-does-tms-therapy-last",
      },
      {
        id: 63,
        title: "Classical Indian Music and the Brain: Exploring Neuroscience, Relaxation & Brain Health",
        excerpt:
          "Karma TMS and the Sunder Foundation explore what happens inside the brain when centuries-old Indian musical traditions meet modern neuroscience.",
        category: "wellness",
        author: "Dr. Keerthy Sunder",
        date: "September 19, 2026",
        readTime: "10 min read",
        image: "images/blog/classical-indian-music-and-the-brain-hero.jpg",
        featured: true,
        url: "/classical-indian-music-and-the-brain",
      },
      {
        id: 62,
        title: "Which Is Worse: Bipolar 1 or Bipolar 2? A Psychiatrist Explains",
        excerpt:
          "Which is worse: bipolar 1 or bipolar 2? Compare acute manic emergencies against the chronic burden of bipolar depression, suicide risk, and advanced treatment paths.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "September 12, 2026",
        readTime: "11 min read",
        image: "images/blog/which-is-worse-bipolar-1-or-bipolar-2-thumb.jpg",
        featured: false,
        url: "/which-is-worse-bipolar-1-or-bipolar-2",
      },
      {
        id: 61,
        title: "A Celebration of Cultural Collaboration in Joshua Tree",
        excerpt: "Indian classical traditions met American jazz in the high desert. A look back at an unforgettable evening of live music and dance by the Sunder Foundation and Karma TMS.",
        category: "wellness",
        author: "Karma TMS Team",
        date: "September 1, 2026",
        readTime: "6 min read",
        image: "images/f30da5d6-629d-4d49-9453-c9de8f87edb6.jpeg",
        featured: false,
        url: "/cultural-collaboration-event",
      },
      {
        id: 57,
        title: "TMS Therapy Pros and Cons: A Complete Patient Guide",
        excerpt:
          "Discover the comprehensive pros and cons of TMS therapy. Compare benefits, side effects, costs, and commitment to decide if TMS is right for you.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "June 12, 2026",
        readTime: "9 min read",
        image: "images/blog/tms-therapy-pros-and-cons-thumb.webp",
        featured: false,
        url: "/tms-therapy-pros-and-cons",
      },
      {
        id: 56,
        title: "TMS Therapy Contraindications: Who Should Avoid TMS?",
        excerpt:
          "Is TMS therapy safe for everyone? Explore the absolute and relative contraindications of TMS therapy, including metal implants, seizures, and other risk factors.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "June 6, 2026",
        readTime: "8 min read",
        image: "images/blog/tms-therapy-contraindications-thumb.webp",
        featured: false,
        url: "/tms-therapy-contraindications",
      },
      {
        id: 55,
        title: "Do Psychiatrists Do Therapy? Understanding Their Role",
        excerpt:
          "Do psychiatrists do therapy? Learn about the role of a psychiatrist, whether they offer talk therapy, and how they differ from psychologists and therapists in California.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "May 11, 2026",
        readTime: "12 min read",
        image: "images/blog/do-psychiatrists-do-therapy-thumb.webp",
        featured: false,
        url: "/do-psychiatrists-do-therapy",
      },
      {
        id: 52,
        title:
          "The Reason TMS Works When 4 Antidepressants Didn't — A Psychiatrist Explains",
        excerpt:
          "If antidepressants haven't worked for you, you're not broken — your brain just needs a different approach. A board-certified psychiatrist explains exactly why TMS succeeds where medication fails.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "April 20, 2026",
        readTime: "11 min read",
        image: "images/blog/why-tms-works-when-antidepressants-dont-banner.png",
        featured: false,
        url: "/why-tms-works-when-antidepressants-dont",
      },
      {
        id: 51,
        title:
          "Your Brain on TMS: What Actually Happens During Those 20 Minutes (Most Clinics Won't Show You This)",
        excerpt:
          "What really happens inside your brain during a TMS session? We break down the neuroscience — from the magnetic pulse to the synaptic change — in plain English.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "April 17, 2026",
        readTime: "10 min read",
        image: "images/blog/your-brain-on-tms-banner.png",
        featured: false,
        url: "/your-brain-on-tms",
      },
      {
        id: 50,
        title: "Does TRICARE Cover TMS Therapy? Coverage, Costs & Requirements",
        excerpt:
          "Does TRICARE cover TMS therapy? Learn about TRICARE TMS coverage, eligibility requirements, costs, and how to access TMS for depression and OCD in Palm Springs.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "April 14, 2026",
        readTime: "12 min read",
        image: "images/blog/does tricare cover tms therapy--.png",
        featured: true,
        url: "/does-tricare-cover-tms-therapy",
      },
      {
        id: 49,
        title: "Is OCD a Disability? ADA Rights, Benefits & Treatment Options",
        excerpt:
          "Is OCD a disability? Learn about OCD disability benefits, ADA coverage, severe OCD symptoms, and treatment options including TMS therapy.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "April 7, 2026",
        readTime: "15 min read",
        image: "images/blog/Is OCD a Disability.png",
        featured: false,
        url: "/is-ocd-a-disability",
      },
      {
        id: 53,
        title: "Mental Health Awareness Month: Why It Matters More Than Ever",
        excerpt:
          "Mental Health Awareness Month every May is a reminder that mental health is health. Learn why awareness matters, how to reduce stigma, and what resources are available for those struggling in the Coachella Valley.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "May 5, 2026",
        readTime: "8 min read",
        image: "images/blog/mental-health-awareness-month-thumb.webp",
        featured: false,
        url: "/mental-health-awareness-month",
      },
      {
        id: 54,
        title: "Is TMS Shock Therapy? The Truth About TMS vs. ECT",
        excerpt:
          "Does TMS use shock therapy? No — it's a common misconception. Learn the critical differences between TMS and ECT, why the word 'shock' is misleading, and what patients in Palm Springs should know.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "May 2, 2026",
        readTime: "9 min read",
        image: "images/blog/is-tms-shock-therapy-banner.png",
        featured: false,
        url: "/is-tms-shock-therapy",
      },
      {
        id: 149,
        title: "How Much Does TMS Therapy Cost in the US?",
        excerpt:
          "Curious about the cost of TMS therapy? We break down the factors that influence the price, from insurance coverage to treatment protocols, and why it's a valuable investment in your future.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "March 20, 2026",
        readTime: "8 min read",
        image: "images/blog/How Much Does TMS Therapy Cost in the US.png",
        featured: false,
        url: "/how-much-does-tms-therapy-cost-in-the-us",
      },
      {
        id: 48,
        title: "When Anxiety Becomes a Disorder: Signs, Types & Treatment",
        excerpt:
          "When does everyday anxiety become a clinical disorder? Learn the warning signs, the 6 most common anxiety disorder types, and modern treatments including TMS therapy in Palm Springs.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "March 14, 2026",
        readTime: "10 min read",
        image: "images/blog/When Anxiety Becomes a Disorder.png",
        featured: true,
        url: "/when-anxiety-becomes-a-disorder",
      },
      {
        id: 47,
        title: "Depression vs Burnout: How to Tell the Difference",
        excerpt:
          "Depression and burnout share overlapping symptoms but require very different treatments. Learn how to tell them apart and what to do if you think you have one or both.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "March 10, 2026",
        readTime: "11 min read",
        image:
          "images/blog/Depression vs Burnout How to Tell the Difference.png",
        featured: false,
        url: "/depression-vs-burnout",
      },
      {
        id: 46,
        title: "Signs Your Depression Needs Professional Treatment",
        excerpt:
          "Not sure if your depression requires professional help? Learn the 10 warning signs that your depression has crossed into a medical condition requiring expert care.",
        category: "depression",
        author: "Dr. Keerthy Sunder",
        date: "March 7, 2026",
        readTime: "10 min read",
        image: "images/blog/Karma blog 2.png",
        featured: false,
        url: "/signs-your-depression-needs-professional-treatment",
      },
      {
        id: 45,
        title: "How Long Does TMS Therapy Take to Work for Depression?",
        excerpt:
          "Wondering how long TMS therapy takes to work for depression? Get a week-by-week breakdown, learn what to expect, and find out what factors affect your response speed.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "March 3, 2026",
        readTime: "9 min read",
        image: "images/blog/KARMA TMS_Blog 1.png",
        featured: false,
        url: "/how-long-does-tms-take-to-work-for-depression",
      },
      {
        id: 44,
        title: "Does Medicaid Cover TMS Therapy? A Complete Guide 2026",
        excerpt:
          "Navigating mental health coverage can be confusing. Here’s everything you need to know about accessing TMS therapy through Medicaid.",
        category: "mental-health",
        author: "Karma TMS Team",
        date: "February 17, 2026",
        readTime: "7 min read",
        image:
          "/assets/images/img-4edeb8afa4c5.png",
        featured: false,
        url: "/does-medicaid-cover-tms-therapy",
      },
      {
        id: 43,
        title: "What Are the First Signs of Schizophrenia?",
        excerpt:
          "Learn the early signs of schizophrenia, from social withdrawal to subtle paranoia. Discover the prodromal phase, risk factors, and treatment options in Palm Springs.",
        category: "mental-health",
        author: "Karma TMS Team",
        date: "February 10, 2026",
        readTime: "7 min read",
        image:
          "/assets/images/img-ad8138d19d0e.png",
        featured: false,
        url: "/what-are-the-first-signs-of-schizophrenia",
      },
      {
        id: 42,
        title: "Is TMS Therapy Actually Worth It? A Transparent Review",
        excerpt:
          "Wondering if TMS therapy is worth it? We provide a transparent, no-hype review of costs, effectiveness, side effects, and long-term results to help you decide.",
        category: "tms-therapy",
        author: "Karma TMS Team",
        date: "February 13, 2026",
        readTime: "8 min read",
        image:
          "/assets/images/img-97a24a70989e.png",
        featured: false,
        url: "/is-tms-therapy-worth-it",
      },
      {
        id: 41,
        title:
          "What Is PrTMS & How Does It Work? A Complete Guide by Karma TMS",
        excerpt:
          "Discover PrTMS (Personalized Repetitive Transcranial Magnetic Stimulation), a non-invasive, drug-free mental health treatment in Palm Springs. Learn how it works, what conditions it treats, and how it differs from traditional TMS.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "February 6, 2026",
        readTime: "8 min read",
        image:
          "/assets/images/img-cbff17e75158.jpg",
        featured: false,
        url: "/what-is-prtms",
      },
      {
        id: 40,
        title:
          "Is TMS Therapy Safe? What Patients Should Know Before Starting Treatment",
        excerpt:
          "Is TMS therapy safe? Discover how this FDA-cleared treatment works, its side effects, and why it's a safe option for depression in Palm Springs and Rancho Mirage.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "February 3, 2026",
        readTime: "8 min read",
        image:
          "/assets/images/img-47a17a2656ac.png",
        featured: false,
        url: "/is-tms-therapy-safe",
      },
      {
        id: 39,
        title: "Top 5 TMS Therapy Clinics in Palm Springs, CA",
        excerpt:
          "Comparing the best TMS providers in Palm Springs. We review the top 5 clinics to help you find the right treatment for depression.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "January 24, 2026",
        readTime: "8 min read",
        image:
          "/assets/images/img-95afa2479a54.png",
        featured: false,
        url: "/top-tms-clinics-palm-springs",
      },
      {
        id: 38,
        title:
          "Is TMS a Hoax? A Deep Dive Into the Science, Myths, and Real Outcomes",
        excerpt:
          "Is TMS a hoax? We dive deep into the science, debunk myths, and explore the real evidence behind Transcranial Magnetic Stimulation therapy.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "January 12, 2026",
        readTime: "9 min read",
        image:
          "/assets/images/img-50f1920d630a.png",
        featured: false,
        url: "/is-tms-a-hoax",
      },
      {
        id: 37,
        title: "Who Is a Good Candidate for TMS Therapy? Complete Guide",
        excerpt:
          "Learn who is a good candidate for TMS therapy, eligibility criteria, benefits, risks, and how to know if TMS treatment is right for you.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "January 7, 2026",
        readTime: "12 min read",
        image:
          "/assets/images/img-858747b3a953.png",
        featured: false,
        url: "/who-is-a-good-candidate-for-tms-therapy",
      },
      {
        id: 36,
        title: "Is TMS Therapy Covered by Insurance? What You Should Know",
        excerpt:
          "Is TMS therapy covered by insurance? Learn eligibility, approval criteria, costs, and coverage details to access effective TMS treatment.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "January 1, 2026",
        readTime: "15 min read",
        image: "images/blog/insurance-coverage-card.svg",
        featured: false,
        url: "/is-tms-therapy-covered-by-insurance",
      },
      {
        id: 35,
        title:
          "Can You Get Disability for Depression? Understanding Your Rights, Benefits, and Treatment Options",
        excerpt:
          "Complete guide to disability benefits for depression, covering SSDI and SSI eligibility, application process, documentation requirements, and treatment options including TMS therapy.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "December 2, 2025",
        readTime: "16 min read",
        image:
          "/assets/images/img-10ee87c8d2d8.png",
        featured: false,
        url: "/can-you-get-disability-for-depression",
      },
      {
        id: 34,
        title:
          "Is Depression a Disability? Understanding Rights, Treatment, and Support Options",
        excerpt:
          "Comprehensive guide on depression as a disability, including legal rights, workplace accommodations, treatment options like TMS therapy, and support resources.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "December 1, 2025",
        readTime: "15 min read",
        image:
          "/assets/images/img-e38b35992ce9.png",
        featured: false,
        url: "/is-depression-a-disability",
      },
      {
        id: 33,
        title: "Does TMS Therapy Work for Anxiety?",
        excerpt:
          "Discover how TMS therapy effectively treats anxiety disorders. Learn about success rates, benefits, treatment process, and what to expect from TMS for anxiety relief.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "November 28, 2025",
        readTime: "14 min read",
        image: "images/blog/does-tms-work-anxiety-card.svg",
        featured: false,
        url: "/does-tms-therapy-work-for-anxiety",
      },
      {
        id: 32,
        title: "How to Avoid Stress During the Holidays?",
        excerpt:
          "Discover practical strategies to manage holiday stress with 7 actionable tips. Learn how to maintain mental wellness during the holiday season.",
        category: "wellness",
        author: "Dr. Keerthy Sunder",
        date: "November 22, 2025",
        readTime: "10 min read",
        image:
          "/assets/images/img-4a604bf630c6.png",
        featured: false,
        url: "/how-to-avoid-stress-during-holidays",
      },
      {
        id: 31,
        title: "How Does ADHD Treatment Work?",
        excerpt:
          "Comprehensive guide to ADHD treatment including medication, behavioral therapy, CBT, and lifestyle modifications. Learn how effective ADHD management works.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "November 15, 2025",
        readTime: "12 min read",
        image:
          "/assets/images/img-4d547f28c7e0.png",
        featured: false,
        url: "/how-does-adhd-treatment-work",
      },
      {
        id: 30,
        title: "TMS Therapy for Treatment Resistant Depression",
        excerpt:
          "Comprehensive guide to TMS therapy as an effective treatment for treatment-resistant depression, including success rates, benefits, and what to expect.",
        category: "tms-therapy",
        author: "karmatmsdev",
        date: "May 28, 2024",
        readTime: "14 min read",
        image:
          "/assets/images/img-a63632252039.png",
        featured: false,
        url: "/tms-therapy-for-treatment-resistant-depression",
      },
      {
        id: 26,
        title: "Discover the Impact of Social Media on Your Mental Well-being",
        excerpt:
          "Understanding how social media affects mental health. Learn about negative effects, warning signs, and strategies for healthier social media habits.",
        category: "tms-therapy",
        author: "karmatmsdev",
        date: "August 16, 2024",
        readTime: "13 min read",
        image:
          "/assets/images/img-ad8e84594761.png",
        featured: false,
        url: "/social-media-mental-wellbeing",
      },
      {
        id: 5,
        title: "How to Help Veterans with PTSD: Therapy, TMS, and Beyond",
        excerpt:
          "Compassionate guide for helping veterans with PTSD, including therapy options, TMS treatment, local resources, and support strategies for families.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "October 13, 2025",
        readTime: "17 min read",
        image:
          "/assets/images/img-70937b3cbb7f.png",
        featured: false,
        url: "/how-to-help-veterans-ptsd",
      },
      {
        id: 6,
        title:
          "Understanding PTSD in Veterans: Signs, Symptoms, and Treatment Paths",
        excerpt:
          "A comprehensive guide to recognizing PTSD in war veterans and Vietnam vets, with modern treatment options including TMS therapy.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "October 20, 2025",
        readTime: "14 min read",
        image:
          "images/blog/understanding-ptsd-veterans-thumb.webp",
        featured: false,
        url: "/understanding-ptsd-veterans",
      },
      {
        id: 7,
        title:
          "TMS for Anxiety in Veterans: A Promising Path Beyond Medication",
        excerpt:
          "Discover how TMS therapy helps veterans manage anxiety through brain regulation, offering hope beyond traditional medications.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "October 27, 2025",
        readTime: "13 min read",
        image:
          "/assets/images/img-48f822a9b4fa.png",
        featured: false,
        url: "/tms-anxiety-veterans",
      },
      {
        id: 10,
        title: "Why does TMS Require Multiple Sessions?",
        excerpt:
          "Understand why TMS therapy requires multiple sessions for lasting results. Learn about neuroplasticity, treatment protocols, and what to expect during your TMS journey.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "July 22, 2025",
        readTime: "10 min read",
        image:
          "/assets/images/img-295dc00c0c2f.png",
        featured: false,
        url: "/why-tms-requires-multiple-sessions",
      },
      {
        id: 11,
        title: "What are the 4 A's of Stress Management?",
        excerpt:
          "Discover the 4 A's of stress management: Avoid, Alter, Adapt, and Accept. Learn practical, evidence-based strategies to reduce stress and improve your mental health.",
        category: "wellness",
        author: "Dr. Keerthy Sunder",
        date: "July 11, 2025",
        readTime: "12 min read",
        image:
          "/assets/images/img-bee8ae415c8f.png",
        featured: false,
        url: "/four-as-stress-management",
      },
      {
        id: 12,
        title: "Is TMS Therapy Permanent?",
        excerpt:
          "Explore the long-term effectiveness of TMS therapy and understand how this innovative treatment can provide lasting relief from depression and other mental health conditions.",
        category: "tms-therapy",
        author: "KarmatmsAdmin",
        date: "June 24, 2025",
        readTime: "10 min read",
        image:
          "/assets/images/img-9c72581f956c.png",
        featured: false,
        url: "/is-tms-therapy-permanent",
      },
      {
        id: 13,
        title: "Is TMS Therapy Legitimate?",
        excerpt:
          "Learn about the scientific evidence and FDA approval behind TMS therapy, and discover why it has become a trusted treatment for depression and mental health conditions.",
        category: "tms-therapy",
        author: "KarmatmsAdmin",
        date: "June 5, 2025",
        readTime: "8 min read",
        image:
          "/assets/images/img-bbfd41cb5565.png",
        featured: false,
        url: "/is-tms-therapy-legitimate",
      },
      {
        id: 14,
        title: "How Successful is TMS Treatment?",
        excerpt:
          "Discover the success rates of TMS treatment based on clinical research and real patient outcomes. Learn what factors contribute to effective TMS therapy results.",
        category: "tms-therapy",
        author: "KarmatmsAdmin",
        date: "May 28, 2025",
        readTime: "9 min read",
        image:
          "/assets/images/img-5f2d44271549.png",
        featured: false,
        url: "/how-successful-is-tms-treatment",
      },
      {
        id: 15,
        title: "The Impact of Screen Time on Mental Health",
        excerpt:
          "Understand how excessive screen time affects mental health and well-being. Learn practical strategies to balance digital life with mental wellness.",
        category: "mental-health",
        author: "karmatms",
        date: "February 4, 2025",
        readTime: "11 min read",
        image:
          "/assets/images/img-5d843761216c.png",
        featured: false,
        url: "/screen-time-mental-health",
      },
      {
        id: 17,
        title:
          "Tech And Mental Health: The Impact Of Technology On Mental Health",
        excerpt:
          "Explore how technology affects mental health—both positively and negatively. Learn about social media impacts and digital wellbeing strategies.",
        category: "mental-health",
        author: "karmatms",
        date: "January 22, 2025",
        readTime: "13 min read",
        image:
          "/assets/images/img-4a0a0258e707.png",
        featured: false,
        url: "/tech-mental-health-impact",
      },
      {
        id: 18,
        title: "Mental Health First Aid: How to Help Someone in Crisis",
        excerpt:
          "Learn essential mental health first aid skills. Recognize crisis signs, provide immediate support, and connect people to professional help.",
        category: "mental-health",
        author: "karmatms",
        date: "January 19, 2025",
        readTime: "15 min read",
        image:
          "/assets/images/img-bcde2b74767f.png",
        featured: false,
        url: "/mental-health-first-aid",
      },
      {
        id: 58,
        title: "Can TMS Therapy Make Depression Worse? What Patients Need to Know",
        excerpt:
          "Can TMS therapy make depression worse? Learn about potential temporary worsening symptoms, how to recognize them, and why TMS remains a safe, effective treatment.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "July 13, 2026",
        readTime: "10 min read",
        image: "images/blog/can-tms-therapy-make-depression-worse-thumb.webp",
        featured: false,
        url: "/can-tms-therapy-make-depression-worse",
      },
      {
        id: 59,
        title: "What Is TMS Therapy Used For? Complete Guide to TMS Applications",
        excerpt:
          "What is TMS therapy used for? Discover FDA-approved and off-label uses of Transcranial Magnetic Stimulation for depression, anxiety, OCD, PTSD, and more.",
        category: "tms-therapy",
        author: "Dr. Keerthy Sunder",
        date: "July 5, 2026",
        readTime: "12 min read",
        image: "images/blog/what-is-tms-therapy-used-for-thumb.webp",
        featured: false,
        url: "/what-is-tms-therapy-used-for",
      },
      {
        id: 60,
        title: "What Are the Treatments for Anxiety Disorders? A Complete Guide",
        excerpt:
          "Discover the most effective treatments for anxiety disorders, including cognitive behavioral therapy (CBT), medications, and innovative options like TMS therapy.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "August 14, 2026",
        readTime: "12 min read",
        image: "images/blog/what-are-the-treatments-for-anxiety-disorders-photo.png",
        featured: false,
        url: "/what-are-the-treatments-for-anxiety-disorders",
      },
      {
        id: 61,
        title: "How Much Does Depression Treatment Cost? A Complete 2026 Guide",
        excerpt:
          "Wondering how much depression treatment costs? Explore 2026 prices for psychotherapy, medications, inpatient care, and TMS therapy, plus insurance coverage in Palm Springs, 29 Palms, & Rancho Mirage.",
        category: "mental-health",
        author: "Dr. Keerthy Sunder",
        date: "August 27, 2026",
        readTime: "14 min read",
        image: "images/blog/how-much-does-depression-treatment-cost-photo.jpg",
        featured: false,
        url: "/how-much-does-depression-treatment-cost",
      },
    ];

    // Use local data directly to ensure immediate availability and fast pagination
    allBlogPosts = localBlogData;

    // Sorting here ensures the initial render and pagination use the sorted order (Newest first)
    allBlogPosts.sort((a, b) => new Date(b.date) - new Date(a.date));

    renderTabs();
    updateFilteredPosts();
    renderCurrentPage();
    renderPagination();
  }

  function renderTabs() {
    tabsContainer.innerHTML = "";
    blogCategories.forEach((cat) => {
      const btn = document.createElement("button");
      btn.className = `blog-tab-btn ${cat.id === activeCategory ? "active" : ""}`;
      btn.textContent = cat.label;
      btn.onclick = () => setCategory(cat.id);
      tabsContainer.appendChild(btn);
    });
  }

  function setCategory(id) {
    if (activeCategory === id) return;
    activeCategory = id;
    currentPage = 1;
    renderTabs();
    updateFilteredPosts();
    renderCurrentPage();
    renderPagination();
  }

  function updateFilteredPosts() {
    let posts =
      activeCategory === "all"
        ? allBlogPosts
        : allBlogPosts.filter((p) => p.category === activeCategory);

    posts.sort((a, b) => new Date(b.date) - new Date(a.date));
    filteredPostsCache = posts;
  }

  function renderCurrentPage() {
    blogGrid.innerHTML = "";
    if (loader) loader.classList.add("hidden");
    if (loadMoreContainer) loadMoreContainer.classList.add("hidden");
    if (endMessage) endMessage.classList.add("hidden");

    if (filteredPostsCache.length === 0) {
      if (noResults) noResults.classList.remove("hidden");
      return;
    }
    if (noResults) noResults.classList.add("hidden");

    const startIndex = (currentPage - 1) * POSTS_PER_PAGE;
    const pagePosts = filteredPostsCache.slice(
      startIndex,
      startIndex + POSTS_PER_PAGE,
    );

    renderPosts(pagePosts);
  }

  function renderPagination() {
    let paginationContainer = document.getElementById("blog-pagination");
    if (!paginationContainer) {
      paginationContainer = document.createElement("div");
      paginationContainer.id = "blog-pagination";
      paginationContainer.className = "blog-pagination-container";
      blogGrid.parentNode.insertBefore(paginationContainer, blogGrid.nextSibling);
    }

    paginationContainer.innerHTML = "";
    const totalPages = Math.ceil(filteredPostsCache.length / POSTS_PER_PAGE);

    if (totalPages <= 1) {
      paginationContainer.style.display = "none";
      return;
    }
    paginationContainer.style.display = "flex";

    // Previous Button
    const prevBtn = document.createElement("button");
    prevBtn.className = `blog-page-btn blog-page-nav ${currentPage === 1 ? "disabled" : ""}`;
    prevBtn.innerHTML = `<i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i> Prev`;
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => goToPage(currentPage - 1);
    paginationContainer.appendChild(prevBtn);

    // Numbered buttons with smart ellipsis
    const pagesToShow = [];
    if (totalPages <= 7) {
      for (let i = 1; i <= totalPages; i++) pagesToShow.push(i);
    } else {
      pagesToShow.push(1);
      if (currentPage > 3) pagesToShow.push("...");

      const start = Math.max(2, currentPage - 1);
      const end = Math.min(totalPages - 1, currentPage + 1);
      for (let i = start; i <= end; i++) {
        pagesToShow.push(i);
      }

      if (currentPage < totalPages - 2) pagesToShow.push("...");
      pagesToShow.push(totalPages);
    }

    pagesToShow.forEach((p) => {
      if (p === "...") {
        const dots = document.createElement("span");
        dots.className = "blog-page-ellipsis";
        dots.textContent = "...";
        paginationContainer.appendChild(dots);
      } else {
        const btn = document.createElement("button");
        btn.className = `blog-page-btn ${p === currentPage ? "active" : ""}`;
        btn.textContent = p;
        btn.onclick = () => goToPage(p);
        paginationContainer.appendChild(btn);
      }
    });

    // Next Button
    const nextBtn = document.createElement("button");
    nextBtn.className = `blog-page-btn blog-page-nav ${currentPage === totalPages ? "disabled" : ""}`;
    nextBtn.innerHTML = `Next <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>`;
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.onclick = () => goToPage(currentPage + 1);
    paginationContainer.appendChild(nextBtn);

    if (window.lucide) window.lucide.createIcons();
  }

  function goToPage(page) {
    const totalPages = Math.ceil(filteredPostsCache.length / POSTS_PER_PAGE);
    if (page < 1 || page > totalPages || page === currentPage) return;
    currentPage = page;
    renderCurrentPage();
    renderPagination();

    // Smooth scroll back to top of blog section
    const tabs = document.getElementById("blog-tabs");
    if (tabs) {
      const headerOffset = 100;
      const elementPosition = tabs.getBoundingClientRect().top;
      const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
      window.scrollTo({ top: offsetPosition, behavior: "smooth" });
    }
  }

  function renderPosts(posts) {
    posts.forEach((post, index) => {
      const card = document.createElement("a");
      const link = post.url || "#"; // Modified to use URL from JSON object directly
      card.href = link;

      // Apply blog-card class directly to the anchor to fix underlines
      card.className = "blog-card group h-full animate-fade-in-up";

      // Animation properties
      card.style.animationDuration = "0.5s";
      card.style.animationFillMode = "forwards";
      card.style.animationDelay = `${(index % POSTS_PER_PAGE) * 0.1}s`;

      card.innerHTML = `
                <div class="blog-card-image-wrapper">
                    <img src="${post.image}" alt="${post.title}" class="blog-card-image">
                    <span class="blog-card-badge">
                        ${blogCategories.find((c) => c.id === post.category)?.label || post.category}
                    </span>
                </div>
                
                <div class="blog-card-content">
                    <h3 class="blog-card-title">
                        ${post.title}
                    </h3>
                    <p class="blog-card-excerpt">
                        ${post.excerpt}
                    </p>
                    
                    <div class="blog-card-footer">
                        <div class="blog-meta-row">
                            <div class="blog-meta-item">
                                <i data-lucide="user" class="w-3 h-3"></i>
                                    <span>${post.author}</span>
                            </div>
                            <div class="blog-meta-item">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                <span>${post.readTime}</span>
                            </div>
                        </div>
                        <div class="blog-action-row">
                            <span class="blog-date">${post.date}</span>
                            <span class="blog-read-more">
                                Read More <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            `;
      blogGrid.appendChild(card);
    });

    if (window.lucide) window.lucide.createIcons();
  }

  init();
}

// ==========================================================================
// 7. Global Accordion Logic (Added for Homepage FAQ)
// ==========================================================================
window.toggleAccordion = function (trigger) {
  const content = trigger.nextElementSibling;
  const isActive = trigger.classList.contains("active");

  // Close all accordions in the same container
  const category = trigger.closest(".accordion");
  if (category) {
    const allTriggers = category.querySelectorAll(".accordion-trigger");
    const allContents = category.querySelectorAll(".accordion-content");

    allTriggers.forEach((t) => t.classList.remove("active"));
    allContents.forEach((c) => c.classList.remove("active"));
  }

  // Toggle current
  if (!isActive) {
    trigger.classList.add("active");
    content.classList.add("active");
  }

  // Refresh icons if needed
  // Refresh icons if needed
  if (window.lucide) window.lucide.createIcons();
};

// ==========================================================================
// 8. Initialization & Routing
// ==========================================================================
document.addEventListener("DOMContentLoaded", () => {
  // Blog Grid
  if (document.getElementById("blog-grid")) {
    initBlogPage();
  }

  // Lucide Icons Fallback (if not handled by components)
  if (window.lucide) window.lucide.createIcons();
});
