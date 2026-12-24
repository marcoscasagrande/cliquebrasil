<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Auth;
use App\Models\AdminUser;

class UsersAdminController extends AdminController
{
    protected bool $requiresMaster = true;

    public function index(): void
    {
        $users = AdminUser::all();
        $permissions = [];
        foreach ($users as $u) {
            $permissions[$u['id']] = \App\Core\Permissions::hasCustom((int) $u['id'])
                ? \App\Core\Permissions::getUserSections((int) $u['id'])
                : null; // null = segue o padrão do papel
        }

        $this->view('users/index', [
            'users'       => $users,
            'permissions' => $permissions,
            'sections'    => \App\Core\Permissions::SECTIONS,
        ]);
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $role = ($_POST['role'] ?? 'editor') === 'admin' ? 'admin' : 'editor';

        if ($name === '' || strlen($username) < 3 || strlen($password) < 8) {
            $this->flash('error', 'Preencha nome, usuário (mín. 3 caracteres) e senha (mín. 8 caracteres).');
            $this->redirect('/admin/usuarios');
            return;
        }

        if (!preg_match('/^[a-zA-Z0-9_.]+$/', $username)) {
            $this->flash('error', 'Use apenas letras, números, ponto e underline no usuário.');
            $this->redirect('/admin/usuarios');
            return;
        }

        if (AdminUser::usernameExists($username, 0)) {
            $this->flash('error', 'Esse nome de usuário já está em uso.');
            $this->redirect('/admin/usuarios');
            return;
        }

        $newUserId = AdminUser::create(['name' => $name, 'username' => $username, 'password' => $password, 'role' => $role]);
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            AdminUser::updateEmail($newUserId, $email);
        }
        $this->log('criou o usuário "' . $name . '" (' . $username . ')');
        $this->flash('success', 'Usuário criado com sucesso.');
        $this->redirect('/admin/usuarios');
    }

    public function updateRole(string $id): void
    {
        $id = (int) $id;
        $role = ($_POST['role'] ?? 'editor') === 'admin' ? 'admin' : 'editor';

        $target = AdminUser::find($id);

        if ($target && $target['role'] === 'master') {
            $this->flash('error', 'O master não pode ser rebaixado por aqui — use "Transferir posição de master" se quiser passar isso pra outra pessoa.');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::updateRole($id, $role);
        $this->log('alterou o papel do usuário "' . ($target['name'] ?? $id) . '" para ' . $role);
        $this->flash('success', 'Papel do usuário atualizado.');
        $this->redirect('/admin/usuarios');
    }

    public function transferMaster(string $id): void
    {
        $id = (int) $id;
        $target = AdminUser::find($id);
        $current = Auth::user();

        if (!$target) {
            $this->redirect('/admin/usuarios');
            return;
        }

        if ($current && $current['id'] === $id) {
            $this->flash('error', 'Você já é o master.');
            $this->redirect('/admin/usuarios');
            return;
        }

        // rebaixa o master atual pra admin, e promove o escolhido
        AdminUser::updateRole((int) $current['id'], 'admin');
        AdminUser::updateRole($id, 'master');
        $_SESSION['admin_role'] = 'admin';

        $this->log('transferiu a posição de master para "' . $target['name'] . '"');
        $this->flash('success', 'Posição de master transferida para "' . $target['name'] . '". Você agora é administrador comum.');
        $this->redirect('/admin');
    }

    public function updateUsername(string $id): void
    {
        $id = (int) $id;
        $newUsername = trim($_POST['new_username'] ?? '');

        if (strlen($newUsername) < 3) {
            $this->flash('error', 'O nome de usuário precisa ter ao menos 3 caracteres.');
            $this->redirect('/admin/usuarios');
            return;
        }

        if (!preg_match('/^[a-zA-Z0-9_.]+$/', $newUsername)) {
            $this->flash('error', 'Use apenas letras, números, ponto e underline no nome de usuário.');
            $this->redirect('/admin/usuarios');
            return;
        }

        if (AdminUser::usernameExists($newUsername, $id)) {
            $this->flash('error', 'Esse nome de usuário já está em uso.');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::updateUsername($id, $newUsername);

        $this->flash('success', 'Nome de usuário atualizado para "' . $newUsername . '".');
        $this->redirect('/admin/usuarios');
    }

    public function updateName(string $id): void
    {
        $id = (int) $id;
        $newName = trim($_POST['new_name'] ?? '');

        if ($newName === '') {
            $this->flash('error', 'Digite um nome.');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::updateName($id, $newName);

        $current = Auth::user();
        if ($current && $current['id'] === $id) {
            $_SESSION['admin_name'] = $newName;
        }

        $this->flash('success', 'Nome atualizado.');
        $this->redirect('/admin/usuarios');
    }

    public function updateEmail(string $id): void
    {
        $id = (int) $id;
        $email = trim($_POST['new_email'] ?? '');

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Digite um e-mail válido.');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::updateEmail($id, $email ?: '');
        $this->log('atualizou o e-mail do usuário #' . $id);
        $this->flash('success', 'E-mail atualizado (usado na recuperação de senha).');
        $this->redirect('/admin/usuarios');
    }

    public function updateAvatar(string $id): void
    {
        $id = (int) $id;
        $path = \App\Core\Uploader::handle('avatar');

        if (!$path) {
            $this->flash('error', 'Envie uma imagem válida (JPG, PNG ou WEBP).');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::updateAvatar($id, $path);

        $current = Auth::user();
        if ($current && $current['id'] === $id) {
            $_SESSION['admin_avatar'] = $path;
        }

        $this->log('atualizou a foto do usuário #' . $id);
        $this->flash('success', 'Foto atualizada.');
        $this->redirect('/admin/usuarios');
    }

    public function updatePermissions(string $id): void
    {
        $id = (int) $id;
        $target = AdminUser::find($id);

        if (!$target) {
            $this->redirect('/admin/usuarios');
            return;
        }

        if ($target['role'] === 'master') {
            $this->flash('error', 'O master já tem acesso a tudo — não precisa (nem dá) configurar permissões pra ele.');
            $this->redirect('/admin/usuarios');
            return;
        }

        $sections = $_POST['sections'] ?? [];
        \App\Core\Permissions::setUserSections($id, is_array($sections) ? $sections : []);

        $this->log('configurou as permissões do usuário "' . $target['name'] . '"');
        $this->flash('success', 'Permissões de "' . $target['name'] . '" atualizadas.');
        $this->redirect('/admin/usuarios');
    }

    public function clearPermissions(string $id): void
    {
        $id = (int) $id;
        $target = AdminUser::find($id);
        \App\Core\Permissions::setUserSections($id, []);
        $this->log('voltou o usuário "' . ($target['name'] ?? $id) . '" para o acesso padrão do papel dele');
        $this->flash('success', 'Permissões customizadas removidas — o usuário volta a seguir o acesso padrão do papel dele.');
        $this->redirect('/admin/usuarios');
    }

    public function delete(string $id): void
    {
        $id = (int) $id;
        $current = Auth::user();

        if ($current && $current['id'] === $id) {
            $this->flash('error', 'Você não pode excluir o próprio usuário enquanto está logado com ele.');
            $this->redirect('/admin/usuarios');
            return;
        }

        $target = AdminUser::find($id);
        if ($target && $target['role'] === 'master') {
            $this->flash('error', 'O master não pode ser excluído. Transfira a posição pra outra pessoa antes, se precisar.');
            $this->redirect('/admin/usuarios');
            return;
        }

        AdminUser::delete($id);
        $this->log('excluiu o usuário "' . ($target['name'] ?? $id) . '"');
        $this->flash('success', 'Usuário removido.');
        $this->redirect('/admin/usuarios');
    }
}
