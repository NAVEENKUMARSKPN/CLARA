window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

const swiper = new Swiper(".mySwiper", {
    loop: true,
    speed: 1000,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

function searchContent() {
    let input = document.getElementById("searchbar").value.toLowerCase(); // fixed
    let items = document.querySelectorAll("#services");

    items.forEach(item => {
        let text = item.textContent.toLowerCase();
        if (text.includes(input)) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }
    });
}

// const product = [
//   {
//     id: 0,
//     image: "images/product/pro1.jpg",
//     title:"Sculptural Bookshelf",
//     price: 299.99
//   },
//   {
//     id: 1,
//     image: "images/product/pro2.jpg",
//     title:"Ergonomic Office Chair",
//     price: 199.99
//   },
//   {
//     id: 2,
//     image: "images/product/pro3.jpg",
//     title:"Modern Upholstered Bed",
//     price: 499.99
//   },
//   {
//     id: 3,
//     image: "images/product/pro4.jpg",
//     title:"Side-by-Side Refrigerator",
//     price: 899.99
//   },
//   {
//     id: 4,
//     image: "images/product/pro4.jpg",
//     title:"Modern Upholstered Sofa",
//     price: 299.99
//   },
//   {
//     id: 5,
//     image: "images/product/pro5.jpg",
//     title:"Accent Chair",
//     price: 199.99
//   },
// ];

// const categories = [...new Set(product.map((item)=>{return item}))];

// document.getElementById("searchbar").addEventListener('keyup',(e)=>{
//   const searchData = e.target.value.toLowerCase();
//   const filterData = categories.filter((item)=> {
//      return item.title.toLowerCase().includes(searchData);
//   });
//   displayitem(filterData);
// });

// const displayitem = (items) => {
//   document.getElementById('root').innerHTML = items.map((item)=>{
//     let {image, title, price} = item;
//     return(`
//       <div class='box'>
//         <div class='img-box'>
//           <img class='images' src="${image}" alt="">
//         </div>
//         <div class='bottom'>
//           <p>${title}</p>
//           <h2>$ ${price}.00</h2>
//           <button>Add to Cart</button>
//         </div>
//       </div>
//     `);
//   }).join('');
// };

// displayitem(product);
function searchContent() {
  let input = document.getElementById("searchbar").value.toLowerCase();

  let items = document.querySelectorAll(".service-card");

  items.forEach(item => {
    let text = item.textContent.toLowerCase();

    if (text.includes(input)) {
      item.parentElement.style.display = "block";
    } else {
      item.parentElement.style.display = "none";
    }
  });
}