@if ($errors->any() || ($errorMessage = Session::get('error')))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-start">
            <span class="alert-icon-wrap me-2 pt-1 text-danger">
                <i class="material-icons" style="font-size: 22px;">error_outline</i>
            </span>
            <div class="alert-message flex-grow-1">
                @if ($errors->any())
                    <strong class="d-block mb-1 text-danger">Por favor revise los siguientes campos:</strong>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @else
                    <span>{{ $errorMessage }}</span>
                @endif
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if ($resetData = Session::get('password_reset_data'))
    <div class="alert alert-success alert-dismissible fade show border border-success-subtle shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <span class="alert-icon-wrap me-2 pt-1 text-success">
                <i class="material-icons" style="font-size: 24px;">lock_reset</i>
            </span>
            <div class="alert-message flex-grow-1">
                <div class="fw-bold mb-1">¡Contraseña restablecida exitosamente!</div>
                <div class="text-secondary small mb-2">
                    Usuario: <strong class="text-dark">{{ $resetData['user'] }}</strong> &bull; Correo: <strong class="text-dark">{{ $resetData['email'] }}</strong>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-dark fw-semibold small">Nueva contraseña temporal:</span>
                    <code class="bg-white text-primary border border-primary-subtle px-2 py-1 rounded fw-bold fs-6 user-select-all" id="tempUserPassword">{{ $resetData['password'] }}</code>
                    <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" onclick="copyResetPassword('{{ $resetData['password'] }}', this)">
                        <i class="material-icons" style="font-size: 16px;">content_copy</i>
                        <span>Copiar</span>
                    </button>
                </div>
                <div class="text-muted text-xs mt-2">
                    <i class="material-icons align-middle" style="font-size: 14px;">info</i>
                    Copie y entregue esta clave al usuario. Por motivos de seguridad, no se volverá a mostrar al recargar la página.
                </div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
    <script>
        function copyResetPassword(text, btn) {
            const showSuccess = () => {
                const prevHtml = btn.innerHTML;
                btn.innerHTML = '<i class="material-icons" style="font-size: 16px;">done</i> <span>Copiado</span>';
                btn.classList.replace('btn-outline-success', 'btn-success');
                btn.classList.add('text-white');
                setTimeout(() => {
                    btn.innerHTML = prevHtml;
                    btn.classList.replace('btn-success', 'btn-outline-success');
                    btn.classList.remove('text-white');
                }, 2000);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showSuccess, () => fallbackCopy(text, showSuccess));
            } else {
                fallbackCopy(text, showSuccess);
            }

            function fallbackCopy(str, cb) {
                const el = document.createElement('textarea');
                el.value = str;
                el.setAttribute('readonly', '');
                el.style.position = 'absolute';
                el.style.left = '-9999px';
                document.body.appendChild(el);
                el.select();
                try {
                    document.execCommand('copy');
                    cb();
                } catch (e) {
                    alert('Contraseña: ' + str);
                }
                document.body.removeChild(el);
            }
        }
    </script>
@elseif ($successMessage = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <span class="alert-icon-wrap me-2 text-success">
                <i class="material-icons" style="font-size: 22px;">check_circle</i>
            </span>
            <div class="alert-message flex-grow-1">
                <span>{{ $successMessage }}</span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if ($infoMessage = Session::get('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <span class="alert-icon-wrap me-2 text-primary">
                <i class="material-icons" style="font-size: 22px;">info</i>
            </span>
            <div class="alert-message flex-grow-1">
                <span>{{ $infoMessage }}</span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif
