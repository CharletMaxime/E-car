import {getTranslation} from '/S3_B1_Papers-Please/public/js/translator/DynamicTranslator.js';

console.log("hcap loaded");

const users = getUsers();
const logins = getLogins();

document.getElementById('form').style.display = 'none';
document.getElementById('selectUserForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const userId = document.getElementById('apprentice').value;
    const user = users.find(u => u.id == userId);
    const login = logins.find(l => l.IDUser == userId);

    if (user) {
        document.getElementById('firstname').value = user.firstName;
        document.getElementById('lastname').value = user.lastName;
        document.getElementById('username').value = login.username;
        document.getElementById('role').value = user.grade.toLowerCase();
        document.getElementById('form').style.display = 'block';
        document.getElementById('IDUser').value = user.id;
        const modal = bootstrap.Modal.getInstance(document.getElementById('selectUserModal'));
        modal.hide();
    }
});

document.getElementById('editButton').addEventListener('click', async function () {
    document.getElementById('title').innerText = await getTranslation('Edit an account');
    document.getElementById('actionType').value = 'edit';
});

document.getElementById('addButton').addEventListener('click', async function () {
    document.getElementById('form').style.display = 'block';
    document.getElementById('title').innerText = await getTranslation('Add an account');
    document.getElementById('actionType').value = 'add';
    document.getElementById('firstname').value = '';
    document.getElementById('lastname').value = '';
    document.getElementById('password').value = '';
    document.getElementById('username').value = '';
    document.getElementById('role').value = '';
    document.getElementById('form').style.display = 'block';
    document.getElementById('IDUser').value = '';
});
document.getElementById('deleteButton').addEventListener('click', async function () {
    document.getElementById('title').innerText = await getTranslation('Delete an account');
    document.getElementById('actionType').value = 'delete';
});

document.getElementById('logButton').addEventListener('click', async function () {
    document.getElementById('title').innerText = await getTranslation('Login as:');
    document.getElementById('actionType').value = 'login';
    document.getElementById("password").removeAttribute('required');

});
