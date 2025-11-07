var toggleMenu = function () {
  document.getElementById("nav").classList.toggle("hide-nav");
};

var toggleProdMenu = function () {
  document.getElementById("prod-menu").classList.toggle("hide");
};

var filterOpen = false;
var activeFilters = [];

function toggleFilter() {
  let filterSymbolImg = document.getElementById("filter-symbol-img");
  if (filterOpen) {
    contraerFilter();
    filterOpen = false;
    filterSymbolImg.src = filterSymbolImg.src.replace("left", "right");
  } else {
    expandirFilter();
    filterOpen = true;
    filterSymbolImg.src = filterSymbolImg.src.replace("right", "left");
  }
}

function contraerFilter() {
  var miDiv = document.getElementById("pills-container");
  miDiv.classList.remove("animate__slideInLeft");
  miDiv.classList.add("animate__animated", "animate__slideOutLeft");
  setTimeout(function () {
    miDiv.style.display = "none";
    resetFilters();
  }, 500);
}

function expandirFilter() {
  var miDiv = document.getElementById("pills-container");
  miDiv.style.display = "block";
  miDiv.classList.remove("animate__slideOutLeft");
  miDiv.classList.add("animate__animated", "animate__slideInLeft");
}

function expandirFilter() {
  var miDiv = document.getElementById("pills-container");
  miDiv.style.display = "block";
  miDiv.classList.remove("animate__slideOutLeft", "fade-out");
  miDiv.classList.add("animate__animated", "animate__slideInLeft", "fade-in");
}

function togglePill(pill, classText) {
  pill.classList.toggle("filter-pill-selected");
  updateActiveFilters(classText);
  updateDisplayedElements();
}

function updateActiveFilters(classText) {
  if (activeFilters.includes(classText)) {
    activeFilters = activeFilters.filter((filter) => filter !== classText);
  } else {
    activeFilters.push(classText);
  }
}

function updateDisplayedElements() {
  var elements = document.querySelectorAll('[class*="filter-item"]');
  console.log(activeFilters);
  var shouldDisplay = false;
  elements.forEach((element) => {
    if (activeFilters.length > 0) {
      shouldDisplay = activeFilters.some((filter) =>
        element.classList.contains(filter)
      );
    } else {
      shouldDisplay = true;
    }

    shouldDisplay
      ? element.classList.remove("animate__fadeOut")
      : element.classList.add("animate__fadeOut");

    shouldDisplay
      ? element.classList.add("animate__fadeIn")
      : element.classList.remove("animate__fadeIn");

    element.style.display = shouldDisplay ? "flex" : "none";
  });
}

function resetFilters() {
  activeFilters = [];
  var pills = document.querySelectorAll(".filter-pill-container");
  pills.forEach((pill) => pill.classList.remove("filter-pill-selected"));
  updateDisplayedElements();
}
var localSelected;
var routes1Selected = [];
var routes2Selected = [];
var productsSelected = [];
var reasonsSelected = [];

function selectLocal(local) {
  let allLocals = document.querySelectorAll(".t-local");
  allLocals.forEach((local) => {
    local.classList.remove("t-local-selected");
  });
  var localEl = document.getElementById("local" + local);
  localEl.classList.add("t-local-selected");
  localSelected = local;
  let step2 = document.getElementById("step2");
  step2.classList.remove("hide");
  let step3 = document.getElementById("step3");
  step3.classList.remove("hide");
  let routeEl = document.getElementById("routes1");
  let routeEl2 = document.getElementById("routes2");
  let map1 = document.getElementById("map1");
  let map2 = document.getElementById("map2");
  console.log(local);
  if (local == 1) {
    routeEl.classList.remove("hide");
    routeEl2.classList.add("hide");
    map1.classList.remove("hide");
    map2.classList.add("hide");
  } else {
    routeEl.classList.add("hide");
    routeEl2.classList.remove("hide");
    map1.classList.add("hide");
    map2.classList.remove("hide");
  }
}

function selectRoute1(route) {
  let code = route[0];
  let routename = route[1];
  let routeEl = document.getElementById("route1" + code);

  routeEl.classList.toggle("t-route-selected");

  if (routes1Selected.includes(routename)) {
    routes1Selected = routes1Selected.filter((r) => r !== routename);
  } else {
    routes1Selected.push(routename);
  }

  document.getElementById("list-error").classList.add("hide");

  //console.log(routes1Selected);
}

function selectRoute2(route) {
  let code = route[0];
  let routename = route[1];
  let routeEl = document.getElementById("route2" + code);
  routeEl.classList.toggle("t-route-selected");
  if (routes2Selected.includes(routename)) {
    routes2Selected = routes2Selected.filter((r) => r !== routename);
  } else {
    routes2Selected.push(routename);
  }
  document.getElementById("list-error").classList.add("hide");
}

function openModal() {
  console.log("open modal");
  let modal = document.getElementById("mail-modal");
  modal.style.visibility = "visible";
  modal.style.opacity = "1";
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
  document.body.style.overflow = "hidden";
}

function closeModal() {
  let modal = document.getElementById("mail-modal");
  modal.style.visibility = "hidden";
  modal.style.opacity = "0";
  /*   window.location = "/"; */
}

function selectProduct(product) {
  let code = product[0];
  let prodname = product[1];
  let prodEl = document.getElementById("product" + code);

  prodEl.classList.toggle("t-route-selected");

  if (productsSelected.includes(prodname)) {
    productsSelected = productsSelected.filter((r) => r !== prodname);
  } else {
    productsSelected.push(prodname);
  }
  //console.log(productsSelected);
  document.getElementById("list-error").classList.add("hide");
}

function selectReason(reason) {
  let code = reason[0];
  let prodname = reason[1];
  let prodEl = document.getElementById("reason" + code);

  prodEl.classList.toggle("t-route-selected");

  if (reasonsSelected.includes(prodname)) {
    reasonsSelected = reasonsSelected.filter((r) => r !== prodname);
  } else {
    reasonsSelected.push(prodname);
  }
  //console.log(reasonsSelected);
  document.getElementById("list-error").classList.add("hide");
}

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".icon-flag").forEach(function (flag) {
    flag.addEventListener("click", function () {
      var selectedLanguage = this.getAttribute("data-lang");
      sessionStorage.setItem("userLanguage", selectedLanguage);
      window.location.reload();
    });
    flag.addEventListener("click", function () {
      var selectedLanguage = this.getAttribute("data-lang");
      window.location.href = "?lang=" + selectedLanguage;
    });
  });

  const formcotizar = document.getElementById("form-cotizar");
  const formcontacto = document.getElementById("form-contacto");
  const formpersonal = document.getElementById("form-personal");
  const formtransportistas = document.getElementById("form-transportistas");
  if (formcotizar) {
    formcotizar.addEventListener("submit", function (e) {
      e.preventDefault(); // Prevenir el envío por defecto del formulario

      // Validación
      if (!validarFormulario()) {
        console.log("Validación fallida.");
        return; // Detener la función si la validación falla
      }

      // Aquí, haz la llamada a tu API
      enviarFormularioCotizar();
    });
    const inputs = formcotizar.querySelectorAll(
      'input[type="text"], input[type="number"], input[type="email"]'
    );
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        cleanError(input);
      });
    });
  }
  if (formcontacto) {
    formcontacto.addEventListener("submit", function (e) {
      e.preventDefault(); // Prevenir el envío por defecto del formulario

      // Validación
      if (!validarFormularioContacto()) {
        console.log("Validación fallida.");
        return; // Detener la función si la validación falla
      }

      // Aquí, haz la llamada a tu API
      enviarFormularioContacto();
    });
    const inputs = formcontacto.querySelectorAll(
      'input[type="text"], input[type="number"], input[type="email"],textarea'
    );
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        cleanError(input);
      });
    });
  }
  if (formpersonal) {
    formpersonal.addEventListener("submit", function (e) {
      e.preventDefault(); // Prevenir el envío por defecto del formulario

      // Validación
      if (!validarFormularioPersonal()) {
        console.log("Validación fallida.");
        return; // Detener la función si la validación falla
      }

      // Aquí, haz la llamada a tu API
      enviarFormularioPersonal();
    });
    const inputs = formpersonal.querySelectorAll(
      'input[type="text"], input[type="number"], input[type="email"],textarea'
    );
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        cleanError(input);
      });
    });
  }
  if (formtransportistas) {
    formtransportistas.addEventListener("submit", function (e) {
      e.preventDefault(); // Prevenir el envío por defecto del formulario

      // Validación
      if (!validarFormulario()) {
        console.log("Validación fallida.");
        return; // Detener la función si la validación falla
      }

      // Aquí, haz la llamada a tu API
      enviarFormularioCotizar();
    });
    const inputs = formtransportistas.querySelectorAll(
      'input[type="text"], input[type="number"], input[type="email"]'
    );
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        cleanError(input);
      });
    });
  }
});

function validarFormularioCotizar() {
  let isValid = true;
  const formulario = document.getElementById("form-cotizar");
  const email = formulario.querySelector('input[type="email"]');
  const inputs = formulario.querySelectorAll(
    'input[name="nombre"], input[name="apellido"], input[name="email"], input[name="telefono"], input[name="ciudad"], input[name="empresa"]'
  );

  /*   if (productsSelected.length == 0) {
    isValid = false;
    const errorDiv = document.getElementById("list-error");
    errorDiv.classList.remove("hide");
  } */

  // Verificar si todos los campos están completos
  inputs.forEach((input) => {
    if (!input.value.trim()) {
      isValid = false;
      // Agregar la clase form-input-error al input
      input.classList.add("form-input-error");
      // Mostrar el div de error correspondiente
      const errorDiv = document.getElementById(input.id + "-error");
      errorDiv.classList.remove("hide");
      // Aquí puedes agregar lógica para mostrar errores
      //mostrarError(input, "Este campo es obligatorio.");
    }
  });

  // Validar email
  if (!validarEmail(email.value)) {
    isValid = false;
    // Agregar la clase form-input-error al input de email
    email.classList.add("form-input-error");
    // Mostrar el div de error correspondiente
    const emailErrorDiv = document.getElementById("email-error");
    emailErrorDiv.classList.remove("hide");
    formulario.scrollIntoView({ behavior: "smooth" });
    //mostrarError(email, "Por favor ingresa un email válido.");
  }

  if (isValid) {
    // Realizar acciones adicionales si el formulario es válido
    // Por ejemplo, enviar datos al servidor o mostrar un mensaje de éxito
    // openModal();
    enviarFormularioCotizar();
  }
}

function validarEmail(email) {
  const re =
    /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
}

function mostrarError(input, mensaje) {
  // Aquí puedes agregar la lógica para mostrar un mensaje de error
  console.error(mensaje);
  //openModal();
}

function enviarFormularioCotizar() {
  // Aquí puedes usar Fetch API o XMLHttpRequest para enviar los datos
  let formData = new FormData(document.getElementById("form-cotizar"));
  let motivosString = productsSelected.join(",");
  formData.append("productos", motivosString);

  fetch("cotizar.php", {
    method: "POST",
    body: formData,
    // Agrega headers si son necesarios
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (data.status === "ok") {
        // Aquí puedes llamar a tu modal si la respuesta es exitosa
        openModal();
      } else {
        // Manejar el caso en que ocurrió un error
        console.error(data.message);
      }
    })
    .catch((error) => {
      //console.error("Error:", error);
      console.log("error");
      // Aquí puedes manejar los errores
    });
}

function validarFormularioContacto() {
  let isValid = true;
  const name = document.getElementById("contact-name");
  const lastname = document.getElementById("contact-lastname");
  const email = document.getElementById("contact-email");
  const message = document.getElementById("contact-message");

  const inputs = [name, lastname, email, message];

  // Verificar si todos los campos están completos
  inputs.forEach((input) => {
    if (!input.value.trim()) {
      isValid = false;
      input.classList.add("form-input-error");
      const errorDiv = document.getElementById(input.id + "-error");
      errorDiv.classList.remove("hide");
    }
  });

  // Validar email
  if (!validarEmail(email.value)) {
    isValid = false;
    email.classList.add("form-input-error");
    const emailErrorDiv = document.getElementById("contact-email-error");
    emailErrorDiv.classList.remove("hide");
  }

  if (reasonsSelected.length == 0) {
    isValid = false;
    const errorDiv = document.getElementById("list-error");
    errorDiv.classList.remove("hide");
  }

  if (isValid) {
    // Realizar acciones adicionales si el formulario es válido
    // Por ejemplo, enviar datos al servidor o mostrar un mensaje de éxito
    // openModal();
    enviarFormularioContacto();
  }
}

function enviarFormularioContacto() {
  // Aquí puedes usar Fetch API o XMLHttpRequest para enviar los datos
  let formData = new FormData(document.getElementById("form-contacto"));
  let motivosString = reasonsSelected.join(",");
  formData.append("motivo", motivosString);

  fetch("contacto.php", {
    method: "POST",
    body: formData,
    // Agrega headers si son necesarios
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (data.status === "ok") {
        // Aquí puedes llamar a tu modal si la respuesta es exitosa
        openModal();
      } else {
        // Manejar el caso en que ocurrió un error
        console.error(data.message);
      }
    })
    .catch((error) => {
      //console.error("Error:", error);
      console.log("error");
      // Aquí puedes manejar los errores
    });
}

function validarFormularioPersonal() {
  let isValid = true;
  const name = document.getElementById("personal-name");
  const lastname = document.getElementById("personal-lastname");
  const address = document.getElementById("personal-address");
  const postalCode = document.getElementById("personal-postal-code");
  const location = document.getElementById("personal-location");
  const province = document.getElementById("personal-province");
  const email = document.getElementById("personal-email");
  const message = document.getElementById("personal-message");

  const inputs = [
    name,
    lastname,
    address,
    postalCode,
    location,
    province,
    email,
    message,
  ];

  // Verificar si todos los campos están completos
  inputs.forEach((input) => {
    console.log(input.id);
    if (!input.value.trim()) {
      isValid = false;
      input.classList.add("form-input-error");
      const errorDiv = document.getElementById(input.id + "-error");
      console.log(input.id + "-error");
      errorDiv.classList.remove("hide");
    }
  });

  // Validar email
  if (!validarEmail(email.value)) {
    isValid = false;
    email.classList.add("form-input-error");
    const emailErrorDiv = document.getElementById("personal-email-error");
    emailErrorDiv.classList.remove("hide");
  }

  if (reasonsSelected.length == 0) {
    isValid = false;
    const errorDiv = document.getElementById("list-error");
    errorDiv.classList.remove("hide");
  }

  if (isValid) {
    // Realizar acciones adicionales si el formulario es válido
    // Por ejemplo, enviar datos al servidor o mostrar un mensaje de éxito
    // openModal();
    enviarFormularioPersonal();
  }
}

function enviarFormularioPersonal() {
  // Aquí puedes usar Fetch API o XMLHttpRequest para enviar los datos
  let formData = new FormData(document.getElementById("form-personal"));
  let motivosString = reasonsSelected.join(",");
  formData.append("interes", motivosString);

  fetch("rrhh.php", {
    method: "POST",
    body: formData,
    // Agrega headers si son necesarios
    //headers: {
    // Importante indicar que estás enviando datos de formulario
    // y el navegador añadirá automáticamente el boundary necesario.
    // "Content-Type": "multipart/form-data",

    //},
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (data.status === "ok") {
        // Aquí puedes llamar a tu modal si la respuesta es exitosa
        openModal();
      } else {
        // Manejar el caso en que ocurrió un error
        console.error(data.message);
      }
    })
    .catch((error) => {
      //console.error("Error:", error);
      console.log("error");
      // Aquí puedes manejar los errores
    });
}

function cleanError(input) {
  input.classList.remove("form-input-error");
  const errorDiv = document.getElementById(input.id + "-error");
  errorDiv.classList.add("hide");
}

function validarFormularioTransportistas() {
  let isValid = true;
  const formulario = document.getElementById("form-transportistas");
  const email = formulario.querySelector('input[type="email"]');
  const inputs = formulario.querySelectorAll(
    'input[name="nombre"], input[name="apellido"], input[name="email"], input[name="telefono"]'
  );

  if (localSelected == 1) {
    if (routes1Selected.length == 0) {
      isValid = false;
      const errorDiv = document.getElementById("list-error");
      errorDiv.classList.remove("hide");
    }
  } else {
    if (routes2Selected.length == 0) {
      isValid = false;
      const errorDiv = document.getElementById("list-error");
      errorDiv.classList.remove("hide");
    }
  }

  inputs.forEach((input) => {
    if (!input.value.trim()) {
      isValid = false;
      input.classList.add("form-input-error");
      const errorDiv = document.getElementById(input.id + "-error");
      errorDiv.classList.remove("hide");
    }
  });

  if (!validarEmail(email.value)) {
    isValid = false;
    email.classList.add("form-input-error");
    const emailErrorDiv = document.getElementById("email-error");
    emailErrorDiv.classList.remove("hide");
    formulario.scrollIntoView({ behavior: "smooth" });
  }

  if (isValid) {
    enviarFormularioTransportistas();
  }
}

function enviarFormularioTransportistas() {
  let formData = new FormData(document.getElementById("form-transportistas"));
  if (localSelected == 1) {
    let motivosString = routes1Selected.join(",");
    formData.append("rutas", motivosString);
    formData.append("planta", "Córdoba");
  } else {
    let motivosString = routes2Selected.join(",");
    formData.append("rutas", motivosString);
    formData.append("planta", "Laboulaye");
  }
  /*   let motivosString = productsSelected.join(",");
  formData.append("productos", motivosString); */

  fetch("transportistas.php", {
    method: "POST",
    body: formData,
    // Agrega headers si son necesarios
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (data.status === "ok") {
        // Aquí puedes llamar a tu modal si la respuesta es exitosa
        openModal();
      } else {
        // Manejar el caso en que ocurrió un error
        console.error(data.message);
      }
    })
    .catch((error) => {
      //console.error("Error:", error);
      console.log("error");
      // Aquí puedes manejar los errores
    });
}
