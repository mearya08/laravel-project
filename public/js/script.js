const testimonial = document.querySelector('.testimonial');
const userImage = document.querySelector('.user-image');
const username = document.querySelector('.username');
const place = document.querySelector('.place'); // updated field
const progressBar = document.querySelector('.progress-bar');

const testimonials = [
  {
    name: 'Miyah Myles',
    place: 'Kochi',
    photo: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-0.3.5&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&s=707b9c33066bf8808c934c8ab394dff6',
    text: "We had a wonderful stay at this resort! The ambience and service were perfect.",
  },
  {
    name: 'June Cha',
    place: 'Thrissur',
    photo: 'https://randomuser.me/api/portraits/women/44.jpg',
    text: 'Absolutely loved the resort! Everything was clean and cozy. Highly recommended!',
  },
  {
    name: 'Iida Niskanen',
    place: 'Trivandrum',
    photo: 'https://randomuser.me/api/portraits/women/68.jpg',
    text: "Perfect getaway! The staff was friendly and the resort exceeded our expectations.",
  },
  {
    name: 'Renee Sims',
    place: 'Alappuzha',
    photo: 'https://randomuser.me/api/portraits/women/65.jpg',
    text: "Our family had an amazing experience here. The location and amenities were superb!",
  },
];

let idx = 1;

function updateTestimonials() {
  const { name, place: nativePlace, photo, text } = testimonials[idx];

  // fade out
  testimonial.parentElement.style.opacity = 0;

  setTimeout(() => {
    testimonial.textContent = text;
    userImage.src = photo;
    username.textContent = name;
    place.textContent = nativePlace; // display native place

    // restart progress bar
    progressBar.style.animation = 'none';
    void progressBar.offsetWidth; // trigger reflow
    progressBar.style.animation = 'grow 10s linear forwards';

    // fade in
    testimonial.parentElement.style.opacity = 1;

    idx++;
    if (idx > testimonials.length - 1) idx = 0;
  }, 500);
}

// initialize progress bar
progressBar.style.animation = 'grow 10s linear forwards';

setInterval(updateTestimonials, 10000);
