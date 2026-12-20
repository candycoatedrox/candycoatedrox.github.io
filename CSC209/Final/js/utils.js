function randInt(min, max) {
    return Math.floor(Math.random() * (max-min)) + min;
}

function arrayIsSubsetOf(arr1,arr2) { return arr1.every(e => arr2.includes(e)); }
function arraysAreEqual(arr1,arr2) { return this.arrayIsSubsetOf(arr1,arr2) && this.arrayIsSubsetOf(arr2,arr1); }

function arrayToRequestString(arr) {
    if (arr.length == 0) return '';
    let arrString = arr[0];
    for (let i = 1; i < arr.length; i++) {
        arrString += '-' + arr[i];
    }
    return arrString;
}

function callAJAX(url, callFunction, ...params) {
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() { callFunction(this, ...params); };
    xhttp.open("GET", url);
    xhttp.send();
}

function ajaxCallDebugMessage(xhttp) {
    console.log(xhttp.responseText);
}

function showErrorModal(modal, textSpan, errorText) {
    textSpan.innerHTML = errorText;
    modal.style.display = "block";
}