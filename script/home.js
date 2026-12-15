const authStatus = document.getElementById('auth-status');

function showLoggedOut() {
  authStatus.replaceChildren();

  const loginLink = document.createElement('a');
  loginLink.href = 'login.html';
  loginLink.className = 'lp-btn-masuk';
  loginLink.textContent = 'Login';
  authStatus.append(loginLink);
}

function showLoggedIn(username) {
  authStatus.replaceChildren();

  const greeting = document.createElement('span');
  greeting.className = 'lp-sapaan';
  greeting.textContent = `Halo, ${username}`;

  const logoutButton = document.createElement('button');
  logoutButton.type = 'button';
  logoutButton.className = 'lp-btn-masuk lp-btn-keluar';
  logoutButton.textContent = 'Keluar';
  logoutButton.addEventListener('click', logout);

  authStatus.append(greeting, logoutButton);
}

async function loadSession() {
  try {
    const response = await fetch('session-status.php');
    if (!response.ok) {
      throw new Error(`Gagal memuat status login (HTTP ${response.status}).`);
    }

    const session = await response.json();
    if (session.authenticated) {
      showLoggedIn(session.username);
    } else {
      showLoggedOut();
    }
  } catch (error) {
    authStatus.textContent = 'Status login tidak dapat dimuat.';
    authStatus.title = error.message;
  }
}

async function logout(event) {
  const button = event.currentTarget;
  button.disabled = true;

  try {
    const response = await fetch('logout.php', { method: 'POST' });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || `Gagal keluar (HTTP ${response.status}).`);
    }

    showLoggedOut();
  } catch (error) {
    button.disabled = false;
    const errorMessage = document.createElement('span');
    errorMessage.className = 'lp-auth-error';
    errorMessage.textContent = error.message;
    authStatus.append(errorMessage);
  }
}

loadSession();
