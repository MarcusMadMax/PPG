AOS.init();

// You can also pass an optional settings object
// below listed default settings
AOS.init({
  // Global settings:
  disable: false, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
  startEvent: "DOMContentLoaded", // name of the event dispatched on the document, that AOS should initialize on
  initClassName: "aos-init", // class applied after initialization
  animatedClassName: "aos-animate", // class applied on animation
  useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
  disableMutationObserver: false, // disables automatic mutations' detections (advanced)
  debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
  throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)

  // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
  offset: 220, // offset (in px) from the original trigger point
  delay: 500, // values from 0 to 3000, with step 50ms
  duration: 3000, // values from 0 to 3000, with step 50ms
  easing: "ease", // default easing for AOS animations
  once: false, // whether animation should happen only once - while scrolling down
  mirror: false, // whether elements should animate out while scrolling past them
  anchorPlacement: "top-bottom", // defines which position of the element regarding to window should trigger the animation
});

const navBarLogo = document.querySelector(".logo a img");
const navBar = document.querySelector("nav");
const taxControlButtons = document.querySelector(
  ".taxonomy-control-container-buttons"
);

///////////////  Menu bar / Header Resizes  \\\\\\\\\\\\\\\\
const header = document.querySelector("nav");

window.addEventListener("scroll", () => {
  const scrollPos = window.scrollY;
  if (scrollPos > 10) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});

////////////////////// Main Menu List item shows | Toggle Chevron\\\\\\\\\\\\\\\\\\\\\\
const subMenuList = document.querySelectorAll(".sub-menu .nav-item");
const subMenu = document.querySelector(".sub-menu");
const subMenuBtn = document.getElementById("menu-item-516");
const styleElem = document.head.appendChild(document.createElement("style"));

subMenuBtn.addEventListener("click", () => {
  subMenuList.forEach((list) => {
    list.classList.toggle("menu-item-show");
  });
  subMenu.classList.toggle("sub-menu-show");

  if (
    styleElem.innerHTML == ".menu-item-516::after {transform: rotate(180deg);}"
  ) {
    styleElem.innerHTML = ".menu-item-516::after {transform: rotate(0deg);}";
  } else {
    styleElem.innerHTML = ".menu-item-516::after {transform: rotate(180deg);}";
  }
});

////////////////Tooltip follow mouse\\\\\\\\\\\\\\\\\\\\\\
var tooltip = document.querySelectorAll(".carouseltooltip");

document.addEventListener("mousemove", fn, false);

function fn(e) {
  for (var i = tooltip.length; i--; ) {
    tooltip[i].style.left = e.pageX + "px";
    tooltip[i].style.top = e.pageY + "px";
  }
}

////////////////Awards blend in\\\\\\\\\\\\\\\\\\\\\\
// const bestBusinessAward = document.querySelector('.best-business-awards')
// const bestSupportAward = document.querySelector('.best-support-awards')

// if ($('#firstName #lastName #email .form').length > 0) {
//Form
//Event handler
function checkFilledIn() {
  var sValue = this.value;
  var oAlphabeticExp = /^[A-Za-z]*$/;
  var bResult = oAlphabeticExp.test(sValue);
  var isValid = false;

  if (sValue == "") {
    this.style.backgroundColor = "red";
    this.style.color = "red";
    this.innerHTML = "Please fill in";
  } else {
    this.style.backgroundColor = "green";
    this.style.color = "green";
    this.innerHTML = "Thank you";
    isValid = true;
  }
  return isValid;
}

function checkLetters() {
  var sValue = this.value;
  var oAlphabeticExp = /^[A-Za-z]*$/;
  var bResult = oAlphabeticExp.test(sValue);
  var isValid = false;

  if (sValue == "") {
    this.parentNode.previousElementSibling.style.color = "#FA0029";
    this.parentNode.previousElementSibling.innerHTML = "Please fill in";
  } else if (bResult == false) {
    this.parentNode.previousElementSibling.style.color = "#FA0029";
    this.parentNode.previousElementSibling.innerHTML = "Only letters";
  } else {
    this.parentNode.previousElementSibling.style.color = "green";
    this.parentNode.previousElementSibling.innerHTML = "Thanks";
    isValid = true;
  }
  return isValid;
}

function checkEmail() {
  var sEmail = this.value;
  var oAlphabeticExp =
    /^([a-zA-Z0-9_.-])+@(([a-zA-Z0-9-])+.)+([a-zA-Z0-9]{2,4})+$/;
  var bResult = oAlphabeticExp.test(sEmail);
  var isValid = false;

  if (sEmail == "") {
    this.parentNode.previousElementSibling.style.color = "#FA0029";
    this.parentNode.previousElementSibling.innerHTML = "Please fill in";
  } else if (bResult == false) {
    this.parentNode.previousElementSibling.style.color = "#FA0029";
    this.parentNode.previousElementSibling.innerHTML = "Not a valid e-mail";
  } else {
    this.parentNode.previousElementSibling.style.color = "green";
    this.parentNode.previousElementSibling.innerHTML = "Thanks";
    isValid = true;
  }
  return isValid;
}

function checkAll(e) {
  e.preventDefault();
  var isFirstName = checkLetters.call(oFirstName);
  var isLastName = checkLetters.call(oLastName);
  var isEmail = checkEmail.call(oEmail);
  var isAllVaild = isFirstName && isEmail && isLastName;

  if (isAllVaild == false) {
    e.preventDefault();
  }
}

//Main programm
// var oFirstName = document.querySelector('#firstName')
// oFirstName.addEventListener('blur', checkLetters)

// var oLastName = document.querySelector('#lastName')
// oLastName.addEventListener('blur', checkLetters)

// var oEmail = document.querySelector('#email')
// oEmail.addEventListener('blur', checkEmail)

// var oForm = document.querySelector('.form')
// oForm.addEventListener('submit', checkAll)

//////////////////////// The Team \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
function openWindow(modal) {
  modal.style.display = "block";
  // setTimeout(() => {
  //   document.addEventListener("click", closeModal);
  // });
}

function closeWindow(modal) {
  modal.style.display = "none";
  // setTimeout(() => {
  //   document.removeEventListener("click", closeModal);
  // });
}

// function closeModal(e) {
//   const modal = getModalRoot(e.target);
//   if (modal) return;

//   [].forEach.call(document.querySelectorAll(".tooltip_modal"), closeWindow);
// }

function getModalRoot(element) {
  if (!element || !element.classList) return null;
  if (element.classList.contains(".modal-content")) return element;
  return getModalRoot(element.parentNode);
}

[].forEach.call(document.querySelectorAll(".tooltip_icon"), (x, i) => {
  x.id = `opener${i}`;
  const modal = document.querySelector(`#${x.id} ~ .tooltip_modal`);

  x.addEventListener("click", () => {
    openWindow(modal);
  });
  modal.querySelector(".close").addEventListener("click", () => {
    closeWindow(modal);
  });
});

/////////////////////////jQuery\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
$(document).ready(function () {
  $(function () {
    if ($("main").is(".queenstown")) {
      /////////////////////////// Header text animation \\\\\\\\\\\\\\\\\\\\\\\\\
      const headerText = document.querySelector(".header-text");
      const stringText = headerText.textContent;
      const splitText = stringText.split("");
      headerText.textContent = "";
      for (let i = 0; i < splitText.length; i++) {
        headerText.innerHTML += "<span>" + splitText[i] + "</span>";
      }

      let character = 0;
      let timer = setInterval(onTick, 60);

      function onTick() {
        const span = headerText.querySelectorAll("span")[character];
        span.classList.add("animate-span");
        character++;
        if (character === splitText.length) {
          complete();
          return;
        }
      }

      function complete() {
        clearInterval(timer);
        timer = null;
      }

      ///////////////////////////// Slide in Teambuilding \\\\\\\\\\\\\\\\\\\\\\\\
      var headerThreeDynamics = document.querySelector("#dynamics h3");
      var headerThreeSupport = document.querySelector("#support h3");

      window.addEventListener("load", () => {
        headerThreeDynamics.classList.add("slide-in");
        headerThreeSupport.classList.add("slide-in");
      });
    }
  });

  //////////////// Boat is moving in \\\\\\\\\\\\\\\\\\\
  $(function () {
    if ($(".home-page .main-section").length > 0) {
      var anime1 = anime({
        targets: ".main-section-am-cup-boat",
        translateX: [0, "-50vw"],
        easing: "linear",
        duration: 1000,
        autoplay: false,
      });

      var mainS = $(".home-page .main-section").offset().top;
      $(document).scroll(function () {
        var scrollTop = $(document).scrollTop();
        var progress = (scrollTop - (mainS - 500)) / 900;
        anime1.seek(anime1.duration * progress);
      });
    }

    if ($(".about-page .about-section").length > 0) {
      var anime1 = anime({
        targets: ".oval-shapes-background",
        rotate: 900,
        easing: "linear",
        duration: 100,
        autoplay: false,
      });

      var mainS = $(".about-page .about-section").offset().top;
      $(document).scroll(function () {
        var scrollTop = $(document).scrollTop();
        var progress = (scrollTop - (mainS - 250)) / 900;
        anime1.seek(anime1.duration * progress);
      });
    }

    //Taxonomy
    if (
      $(".what-we-do-page .taxonomy-control-container .container").length > 0
    ) {
      var mixer = mixitup(
        ".what-we-do-page .taxonomy-control-container .container"
      );
    }
  });

  ///////////////////////////// Contact \\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  $(function () {
    $(".face").click(function () {
      var sState = $(this).data("state");
      var arrow = Array.from(document.querySelectorAll(".fa-chevron-down"));
      /////// Rotate Chevron \\\\\\\
      this.children[0].children[1].classList.toggle("arrow-up-down");

      if (sState == "closed") {
        //open it
        $(this).next().slideDown(400);
        // $(this).animate(1000).css('border-bottom', '2px solid rgba(0, 0, 0, 0)')
        sState = $(this).data("state", "open");
      } else {
        $(this).next().slideUp(600);
        // $(this).animate(1000).css('border-bottom', '2px solid rgba(0, 0, 0, 0.5)')
        sState = $(this).data("state", "closed");
      }
    });
  });
});

var face = document.querySelector(".face");

///////////////////////////// Parllax scrolling Queenstown \\\\\\\\\\\\\\\\\\\\\\\\
const translate = document.querySelectorAll(".translate");
const article = document.querySelector(".article");

window.addEventListener("scroll", () => {
  let scroll = window.pageYOffset;

  translate.forEach((element) => {
    let speed = element.dataset.speed;
    element.style.transform = `translateY(-${scroll * speed}px)`;
  });
});
