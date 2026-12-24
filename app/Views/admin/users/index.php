<?php $pageTitle = 'Usuários do Admin'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Adicionar usuário</h3>
  <div class="hint" style="margin-bottom:12px;">
    <strong>Master</strong>: só uma pessoa, acesso total e é quem gerencia usuários e permissões — você.<br>
    <strong>Administrador</strong>: acesso total ao conteúdo (não gerencia usuários), a menos que você personalize as permissões dele.<br>
    <strong>Editor</strong>: acesso a conteúdo (Páginas, Postagens, Destaques, etc.), sem Configurações/Backups/Visitas/Newsletter — a menos que você personalize.
  </div>
  <form method="POST" action="<?= BASE_URL ?>/admin/usuarios" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="name">Nome</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="field">
        <label for="username">Usuário (login)</label>
        <input type="text" id="username" name="username" minlength="3" pattern="[a-zA-Z0-9_.]+" required>
      </div>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="email">E-mail (opcional, usado p/ recuperar senha)</label>
        <input type="email" id="email" name="email">
      </div>
      <div class="field">
        <label for="role">Papel</label>
        <select id="role" name="role">
          <option value="editor">Editor</option>
          <option value="admin">Administrador</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" minlength="8" required>
      </div>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Criar usuário</button>
    </div>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Usuários atuais</h3>
  <table class="admin-table">
    <thead><tr><th>Foto</th><th>Nome</th><th>Usuário</th><th>E-mail</th><th>Papel</th><th>Permissões</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td>
            <details>
              <summary style="cursor:pointer; list-style:none;">
                <?php if (!empty($u['avatar_path'])): ?>
                  <img src="<?= htmlspecialchars(bh_image_url($u['avatar_path'])) ?>" alt="" style="width:36px; height:36px; border-radius:50%; object-fit:cover; vertical-align:middle;">
                <?php else: ?>
                  <span style="display:inline-flex; width:36px; height:36px; border-radius:50%; background:var(--a-dark); color:#EFE9DD; align-items:center; justify-content:center; font-family:'Oswald',sans-serif; vertical-align:middle;"><?= strtoupper(bh_first_letter($u['name'])) ?></span>
                <?php endif; ?>
              </summary>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/foto" enctype="multipart/form-data" style="margin-top:8px;">
                    <?= \App\Core\Csrf::field() ?>
                <input type="file" name="avatar" accept="image/*" style="font-size:0.78rem;">
                <button type="submit" class="btn btn-secondary btn-sm">Salvar</button>
              </form>
            </details>
          </td>
          <td>
            <details>
              <summary style="cursor:pointer; list-style:none;">
                <?= htmlspecialchars($u['name']) ?>
                <span style="color:var(--a-ember); font-size:0.78rem; margin-left:6px;">(alterar)</span>
              </summary>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/nome" style="display:flex; gap:6px; margin-top:8px;">
                    <?= \App\Core\Csrf::field() ?>
                <input type="text" name="new_name" value="<?= htmlspecialchars($u['name']) ?>" style="width:150px; padding:6px 8px; border:1.5px solid var(--a-border); border-radius:5px;">
                <button type="submit" class="btn btn-secondary btn-sm">Salvar</button>
              </form>
            </details>
          </td>
          <td>
            <details>
              <summary style="cursor:pointer; list-style:none;">
                <?= htmlspecialchars($u['username']) ?>
                <span style="color:var(--a-ember); font-size:0.78rem; margin-left:6px;">(alterar)</span>
              </summary>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/usuario" style="display:flex; gap:6px; margin-top:8px;">
                    <?= \App\Core\Csrf::field() ?>
                <input type="text" name="new_username" value="<?= htmlspecialchars($u['username']) ?>" minlength="3" pattern="[a-zA-Z0-9_.]+" style="width:150px; padding:6px 8px; border:1.5px solid var(--a-border); border-radius:5px;">
                <button type="submit" class="btn btn-secondary btn-sm">Salvar</button>
              </form>
            </details>
          </td>
          <td>
            <details>
              <summary style="cursor:pointer; list-style:none;">
                <?= htmlspecialchars($u['email'] ?? '') ?: '<span style="color:var(--a-muted);">(nenhum)</span>' ?>
                <span style="color:var(--a-ember); font-size:0.78rem; margin-left:6px;">(alterar)</span>
              </summary>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/email" style="display:flex; gap:6px; margin-top:8px;">
                    <?= \App\Core\Csrf::field() ?>
                <input type="email" name="new_email" value="<?= htmlspecialchars($u['email'] ?? '') ?>" placeholder="usado p/ recuperar senha" style="width:180px; padding:6px 8px; border:1.5px solid var(--a-border); border-radius:5px;">
                <button type="submit" class="btn btn-secondary btn-sm">Salvar</button>
              </form>
            </details>
          </td>
          <td>
            <?php if ($u['role'] === 'master'): ?>
              <span class="badge badge-published">👑 Master</span>
            <?php else: ?>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/papel" style="display:inline-flex; gap:6px; align-items:center;">
                    <?= \App\Core\Csrf::field() ?>
                <select name="role" onchange="this.form.submit()">
                  <option value="editor" <?= $u['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                  <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select>
              </form>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/transferir-master" data-confirm="Transferir a posição de master para &quot;<?= htmlspecialchars($u['name']) ?>&quot;? Você vira administrador comum." style="margin-top:6px;">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary btn-sm" style="font-size:0.72rem;">Tornar master</button>
              </form>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($u['role'] === 'master'): ?>
              <span style="color:var(--a-muted); font-size:0.82rem;">Acesso total</span>
            <?php else: ?>
              <details>
                <summary style="cursor:pointer; list-style:none; color:var(--a-ember); font-size:0.82rem;">
                  <?= $permissions[$u['id']] === null ? 'Padrão do papel' : count($permissions[$u['id']]) . ' seção(ões) customizada(s)' ?>
                  (configurar)
                </summary>
                <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/permissoes" style="margin-top:10px; max-width:280px;">
                      <?= \App\Core\Csrf::field() ?>
                  <div class="hint" style="margin-bottom:8px;">
                    Marque só as seções que essa pessoa deve enxergar no menu. Sem marcar nada e salvando
                    assim, ela segue o acesso padrão do papel dela (<?= $u['role'] === 'admin' ? 'tudo' : 'só conteúdo' ?>).
                  </div>
                  <?php foreach ($sections as $key => $label): ?>
                    <label style="display:block; font-size:0.82rem; margin-bottom:4px;">
                      <input type="checkbox" name="sections[]" value="<?= $key ?>"
                        <?= ($permissions[$u['id']] !== null && in_array($key, $permissions[$u['id']], true)) ? 'checked' : '' ?>>
                      <?= htmlspecialchars($label) ?>
                    </label>
                  <?php endforeach; ?>
                  <button type="submit" class="btn btn-secondary btn-sm" style="margin-top:8px;">Salvar permissões</button>
                </form>
                <?php if ($permissions[$u['id']] !== null): ?>
                  <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/permissoes/limpar" style="margin-top:6px;">
                        <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-danger btn-sm">Voltar ao padrão do papel</button>
                  </form>
                <?php endif; ?>
              </details>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($u['role'] !== 'master'): ?>
              <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/<?= $u['id'] ?>/excluir" data-confirm="Excluir este usuário?">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
