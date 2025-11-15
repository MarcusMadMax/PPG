/////////////////////////// Header text animation \\\\\\\\\\\\\\\\\\\\\\\\\
const headerText = document.querySelector('.header-text')
const stringText = headerText.textContent
const splitText = stringText.split('');
headerText.textContent = '';
for(let i = 0; i < splitText.length; i++){
    headerText.innerHTML += '<span>' + splitText[i] + '</span>'
}

let character = 0;
let timer = setInterval(onTick, 60);

function onTick(){
    const span = headerText.querySelectorAll('span')[character];
    span.classList.add('animate-span');
    character++
    if(character === splitText.length){
        complete();
        return
    }
}

function complete(){
    clearInterval(timer);
    timer = null;
}

///////////////////////////// Slide in Generic Queenstown header \\\\\\\\\\\\\\\\\\\\\\\\
var headerThreeDynamics = document.querySelector('#dynamics h3');
var headerThreeSupport = document.querySelector('#support h3')

window.addEventListener('load', () => {
    headerThreeDynamics.classList.add('slide-in');
    headerThreeSupport.classList.add('slide-in');
})