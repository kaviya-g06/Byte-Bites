const form = document.querySelector("#login-form");

if (form) {
  const emailInput = document.querySelector("#email");
  const passwordInput = document.querySelector("#password");
  const rememberInput = document.querySelector("#remember-me");
  const passwordToggle = document.querySelector("#password-toggle");
  const loginButton = document.querySelector("#login-button");
  const buttonLabel = loginButton.querySelector(".button-label");
  const formMessage = document.querySelector("#form-message");

  function showMessage(message) {
    formMessage.textContent = message;
    formMessage.classList.add("is-visible");
  }

  function clearMessage() {
    formMessage.textContent = "";
    formMessage.classList.remove("is-visible");
  }

  function setFieldError(input, message) {
    const error = document.querySelector(`#${input.id}-error`);
    input.setAttribute("aria-invalid", message ? "true" : "false");
    error.textContent = message;
    error.classList.toggle("is-visible", Boolean(message));
  }

  function validateForm() {
    let isValid = true;
    const email = emailInput.value.trim();

    if (!email) {
      setFieldError(emailInput, "Please enter your email address.");
      isValid = false;
    } else if (!emailInput.validity.valid) {
      setFieldError(emailInput, "Please enter a valid email address.");
      isValid = false;
    } else {
      setFieldError(emailInput, "");
    }

    if (!passwordInput.value) {
      setFieldError(passwordInput, "Please enter your password.");
      isValid = false;
    } else {
      setFieldError(passwordInput, "");
    }

    return isValid;
  }

  function setLoading(isLoading) {
    loginButton.disabled = isLoading;
    loginButton.classList.toggle("is-loading", isLoading);
    loginButton.setAttribute("aria-busy", String(isLoading));
    buttonLabel.textContent = isLoading ? "Logging in..." : "Login";
  }

  passwordToggle.addEventListener("click", () => {
    const isVisible = passwordInput.type === "text";
    passwordInput.type = isVisible ? "password" : "text";
    passwordToggle.textContent = isVisible ? "Show" : "Hide";
    passwordToggle.setAttribute("aria-label", isVisible ? "Show password" : "Hide password");
    passwordToggle.setAttribute("aria-pressed", String(!isVisible));
  });

  document.querySelector("#forgot-password").addEventListener("click", (event) => {
    event.preventDefault();
    showMessage("Password recovery isn't available yet. Please contact FoodieHub support for help.");
  });

  document.querySelector("#google-login").addEventListener("click", () => {
    showMessage("Google sign-in isn't configured yet.");
  });

  emailInput.addEventListener("input", () => {
    if (emailInput.getAttribute("aria-invalid") === "true") setFieldError(emailInput, "");
    clearMessage();
  });

  passwordInput.addEventListener("input", () => {
    if (passwordInput.getAttribute("aria-invalid") === "true") setFieldError(passwordInput, "");
    clearMessage();
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    clearMessage();

    if (!validateForm()) {
      form.querySelector('[aria-invalid="true"]').focus();
      return;
    }

    const endpoint = form.dataset.loginEndpoint.trim();
    if (!endpoint) {
      showMessage("Login is not connected yet. Please try again when authentication is available.");
      return;
    }

    setLoading(true);
    try {
      const response = await fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "same-origin",
        body: JSON.stringify({
          email: emailInput.value.trim(),
          password: passwordInput.value,
          rememberMe: rememberInput.checked
        })
      });

      if (response.status === 401) {
        showMessage("The email address or password is incorrect.");
        return;
      }

      if (!response.ok) {
        showMessage("We couldn't sign you in right now. Please try again.");
        return;
      }

      window.location.assign(form.dataset.homeUrl || "../");
    } catch {
      showMessage("We couldn't reach the login service. Check your connection and try again.");
    } finally {
      setLoading(false);
    }
  });
}
