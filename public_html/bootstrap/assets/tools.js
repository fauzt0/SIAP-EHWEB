//notificaciones pequeñas para alertas del sistema
function notifyShow(message, type) {
    var duration = 5000; //duracion de las notificaciones default 5s
    var ripple = false;
    var dismissible = true;
    var positionX = "right";
    var positionY = "top";
    window.notyf.open({
        type,
        message,
        duration,
        ripple,
        dismissible,
        position: {
            x: positionX,
            y: positionY
        }
    });
}

//notificaciones grandes para alertas del sistema
function bigNotificationShow(message, title, type) {
    let modal_class = "modal-" + type;
    let modal_title = title;
    let modal_message = message;
    //quitamos las clases info, success, warning y danger
    $("#ModalAlert").removeClass('modal-success');
    $("#ModalAlert").removeClass('modal-warning');
    $("#ModalAlert").removeClass('modal-danger');
    $("#ModalAlert").removeClass('modal-info');

    //agregamos la clase correspondiente
    $("#ModalAlert").addClass(modal_class);
    $("#ModalAlertTitle").html(modal_title);
    $("#ModalAlertBody").html(modal_message);


    //mostramos el modal
    ModalAlert.show();

}

/**
 * PLUGIN-000b: pestañas de plugin en un offcanvas (nav-tabs + tab-content).
 * tabs: [{id, title, icon, html}]
 */
function erpPluginTabs(nav, content, tabs, prefix) {
    if (!nav || !content) {
        return;
    }
    prefix = prefix || 'erp-plg';
    nav.querySelectorAll('.erp-plugin-tab').forEach(function (el) { el.remove(); });
    content.querySelectorAll('.erp-plugin-pane').forEach(function (el) { el.remove(); });
    if (!tabs || !tabs.length) {
        return;
    }
    tabs.forEach(function (tab, i) {
        var rawId = String(tab.id || i).replace(/[^a-zA-Z0-9_-]/g, '');
        var paneId = prefix + '-' + (rawId || String(i));
        var li = document.createElement('li');
        li.className = 'nav-item erp-plugin-tab';
        var btn = document.createElement('button');
        btn.className = 'nav-link';
        btn.type = 'button';
        btn.setAttribute('data-bs-toggle', 'tab');
        btn.setAttribute('data-bs-target', '#' + paneId);
        if (tab.icon) {
            var ic = document.createElement('i');
            ic.className = 'fas fa-fw ' + String(tab.icon).replace(/[^a-z0-9-]/gi, '') + ' me-1';
            btn.appendChild(ic);
        }
        btn.appendChild(document.createTextNode(tab.title || 'Plugin'));
        li.appendChild(btn);
        nav.appendChild(li);
        var pane = document.createElement('div');
        pane.className = 'tab-pane fade erp-plugin-pane';
        pane.id = paneId;
        pane.innerHTML = tab.html || '';
        content.appendChild(pane);
    });
}

function erpOffcanvasWithPluginTabs(bodyEl, coreHtml, tabs, prefix) {
    if (!bodyEl) {
        return;
    }
    if (!tabs || !tabs.length) {
        bodyEl.innerHTML = coreHtml;
        return;
    }
    prefix = prefix || 'erp-oc';
    bodyEl.innerHTML = '<ul class="nav nav-tabs mb-3" role="tablist"></ul><div class="tab-content"></div>';
    var nav = bodyEl.querySelector('.nav-tabs');
    var content = bodyEl.querySelector('.tab-content');
    nav.innerHTML = '<li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#' + prefix + '-core" type="button">Detalle</button></li>';
    content.innerHTML = '<div class="tab-pane fade show active" id="' + prefix + '-core">' + coreHtml + '</div>';
    erpPluginTabs(nav, content, tabs, prefix);
}