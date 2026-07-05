'use strict';

const $ = (s) => document.querySelector(s);
const $$ = (s) => document.querySelectorAll(s);

// Clock
function updateDateTime() {
    const el = $('#datetime');
    if (!el) return;
    const span = el.querySelector('span');
    if (!span) return;
    span.textContent = new Date().toLocaleString('ru-RU', {
        weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    });
}
setInterval(updateDateTime, 1000);
updateDateTime();

// Password Toggle
window.togglePassword = function() {
    const input = $('#password');
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
};

// Password Strength
document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = $('#password');
    const strengthEl = $('#passwordStrength');
    
    if (passwordInput && strengthEl) {
        passwordInput.addEventListener('input', () => {
            const v = passwordInput.value;
            let s = 0;
            if (v.length >= 8) s++;
            if (/[A-Z]/.test(v)) s++;
            if (/[a-z]/.test(v)) s++;
            if (/[0-9]/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            
            const colors = ['#ef4444', '#f59e0b', '#f59e0b', '#10b981', '#10b981'];
            const labels = ['Очень слабый', 'Слабый', 'Средний', 'Сильный', 'Очень сильный'];
            
            if (v.length === 0) { strengthEl.innerHTML = ''; return; }
            
            const i = Math.min(s, 4);
            strengthEl.innerHTML = `
                <div style="display:flex;gap:4px;margin-bottom:4px">
                    ${[1,2,3,4,5].map(j => `<div style="flex:1;height:4px;border-radius:2px;background:${j<=s?colors[i]:'rgba(255,255,255,0.1)'}"></div>`).join('')}
                </div>
                <span style="font-size:0.75rem;color:${colors[i]}">${labels[i]}</span>`;
        });
    }
    
    // Sidebar toggle
    const sidebar = $('#sidebar');
    const toggle = $('#sidebarToggle');
    if (sidebar && toggle) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && sidebar.classList.contains('open')) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) sidebar.classList.remove('open');
            }
        });
    }
    
    // Render charts
    if (typeof chartData !== 'undefined' && chartData) {
        new SimpleChart('registrationsChart', chartData, 'line');
    }
    if (typeof userStats !== 'undefined' && userStats && Array.isArray(userStats)) {
        new SimpleChart('rolesChart', userStats, 'roles');
    }
    
    // Animate stat counters
    document.querySelectorAll('.crm-stat-value[data-target]').forEach(el => {
        const target = parseInt(el.dataset.target) || 0;
        animateNumber(el, target);
    });
    
    // Auto-hide alerts
    $$('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            alert.style.transition = 'all 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    // Form validation
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', (e) => {
            let valid = true;
            form.querySelectorAll('[required]').forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = 'var(--accent-red)';
                    valid = false;
                } else {
                    input.style.borderColor = '';
                }
            });
            if (!valid) e.preventDefault();
        });
    });
});

// Chart
class SimpleChart {
    constructor(canvasId, data, type) {
        this.canvas = document.getElementById(canvasId);
        this.data = data;
        this.type = type || 'bar';
        this.baseHeight = 280;
        if (this.canvas) {
            this.ctx = this.canvas.getContext('2d');
            this.resize();
            this.draw();
            window.addEventListener('resize', () => { this.resize(); this.draw(); });
        }
    }
    
    resize() {
        if (!this.canvas) return;
        const rect = this.canvas.parentElement.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        this.width = rect.width;
        this.height = this.baseHeight;
        this.canvas.width = this.width * dpr;
        this.canvas.height = this.height * dpr;
        this.canvas.style.width = this.width + 'px';
        this.canvas.style.height = this.height + 'px';
        this.ctx.setTransform(1, 0, 0, 1, 0, 0);
        this.ctx.scale(dpr, dpr);
    }
    
    draw() {
        if (!this.canvas || !this.data) return;
        const ctx = this.ctx;
        ctx.clearRect(0, 0, this.width, this.height);
        
        if (this.type === 'line') {
            this._drawLineChart(ctx);
        } else if (this.type === 'donut') {
            this._drawDonutChart(ctx);
        } else if (this.type === 'roles') {
            this._drawRolesChart(ctx);
        } else {
            this._drawBarChart(ctx);
        }
    }
    
    _drawLineChart(ctx) {
        const data = this.data;
        if (!data.labels || !data.values) return;
        const pad = { top: 30, right: 20, bottom: 40, left: 50 };
        const w = this.width - pad.left - pad.right;
        const h = this.height - pad.top - pad.bottom;
        const max = Math.max(...data.values, 1);
        const stepX = w / Math.max(data.values.length - 1, 1);
        
        // Grid lines
        ctx.strokeStyle = 'rgba(255,255,255,0.05)';
        ctx.lineWidth = 1;
        for (let i = 0; i <= 4; i++) {
            const y = pad.top + (h / 4) * i;
            ctx.beginPath();
            ctx.moveTo(pad.left, y);
            ctx.lineTo(this.width - pad.right, y);
            ctx.stroke();
        }
        
        // Y-axis labels
        ctx.fillStyle = 'rgba(255,255,255,0.3)';
        ctx.font = '10px Inter, sans-serif';
        ctx.textAlign = 'right';
        for (let i = 0; i <= 4; i++) {
            const val = Math.round(max - (max / 4) * i);
            const y = pad.top + (h / 4) * i + 3;
            ctx.fillText(val, pad.left - 8, y);
        }
        
        // Draw line
        const points = data.values.map((val, i) => ({
            x: pad.left + i * stepX,
            y: pad.top + h - (val / max) * h
        }));
        
        // Fill gradient under line
        const grad = ctx.createLinearGradient(0, pad.top, 0, pad.top + h);
        grad.addColorStop(0, 'rgba(59,130,246,0.3)');
        grad.addColorStop(1, 'rgba(59,130,246,0)');
        
        ctx.beginPath();
        ctx.moveTo(points[0].x, pad.top + h);
        points.forEach(p => ctx.lineTo(p.x, p.y));
        ctx.lineTo(points[points.length - 1].x, pad.top + h);
        ctx.closePath();
        ctx.fillStyle = grad;
        ctx.fill();
        
        // Line
        ctx.beginPath();
        points.forEach((p, i) => {
            if (i === 0) ctx.moveTo(p.x, p.y);
            else ctx.lineTo(p.x, p.y);
        });
        ctx.strokeStyle = '#3b82f6';
        ctx.lineWidth = 2.5;
        ctx.lineJoin = 'round';
        ctx.stroke();
        
        // Points
        points.forEach((p, i) => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
            ctx.fillStyle = '#3b82f6';
            ctx.fill();
            ctx.strokeStyle = '#0a0e1a';
            ctx.lineWidth = 2;
            ctx.stroke();
        });
            
        // X labels
        ctx.fillStyle = 'rgba(255,255,255,0.4)';
        ctx.font = '10px Inter, sans-serif';
        ctx.textAlign = 'center';
        data.labels.forEach((label, i) => {
            if (i % 2 === 0 || data.labels.length <= 7) {
                ctx.fillText(label, pad.left + i * stepX, this.height - pad.bottom + 18);
            }
        });
    }
    
    _drawDonutChart(ctx) {
        const data = this.data;
        if (!Array.isArray(data)) return;
        const total = data.reduce((sum, d) => sum + d.value, 0) || 1;
        const cx = this.width / 2;
        const cy = this.height / 2;
        const radius = Math.min(this.width, this.height) / 2 - 40;
        const innerRadius = radius * 0.6;
        const colors = ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'];
        
        let startAngle = -Math.PI / 2;
        data.forEach((item, i) => {
            const angle = (item.value / total) * Math.PI * 2;
            
            // Outer arc
            ctx.beginPath();
            ctx.arc(cx, cy, radius, startAngle, startAngle + angle);
            ctx.arc(cx, cy, innerRadius, startAngle + angle, startAngle, true);
            ctx.closePath();
            ctx.fillStyle = colors[i % colors.length];
            ctx.fill();
            
            // Label
            const midAngle = startAngle + angle / 2;
            const labelX = cx + Math.cos(midAngle) * (radius + 20);
            const labelY = cy + Math.sin(midAngle) * (radius + 20);
            ctx.fillStyle = 'rgba(255,255,255,0.7)';
            ctx.font = '11px Inter, sans-serif';
            ctx.textAlign = labelX > cx ? 'left' : 'right';
            ctx.fillText(item.label + ' (' + item.value + ')', labelX, labelY);
            
            startAngle += angle;
        });
        
        // Center text
        ctx.fillStyle = 'rgba(255,255,255,0.9)';
        ctx.font = 'bold 24px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(total, cx, cy - 2);
        ctx.fillStyle = 'rgba(255,255,255,0.4)';
        ctx.font = '11px Inter, sans-serif';
        ctx.fillText('всего', cx, cy + 16);
    }
    
    _drawRolesChart(ctx) {
        const data = this.data;
        if (!Array.isArray(data)) return;
        const max = Math.max(...data.map(d => d.value), 1);
        const colors = ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'];
        const pad = { top: 20, right: 40, bottom: 20, left: 100 };
        const w = this.width - pad.left - pad.right;
        const h = this.height - pad.top - pad.bottom;
        const barH = Math.min(40, h / data.length - 12);
        const gap = (h - barH * data.length) / (data.length + 1);
        
        data.forEach((item, i) => {
            const y = pad.top + gap + i * (barH + gap);
            const barW = (item.value / max) * w;
            
            // Label
            ctx.fillStyle = 'rgba(255,255,255,0.6)';
            ctx.font = '12px Inter, sans-serif';
            ctx.textAlign = 'right';
            ctx.fillText(item.label, pad.left - 12, y + barH / 2 + 4);
            
            // Background bar
            ctx.fillStyle = 'rgba(255,255,255,0.04)';
            ctx.beginPath();
            ctx.roundRect(pad.left, y, w, barH, 6);
            ctx.fill();
            
            // Value bar
            const grad = ctx.createLinearGradient(pad.left, 0, pad.left + w, 0);
            grad.addColorStop(0, colors[i % colors.length]);
            grad.addColorStop(1, colors[i % colors.length] + '88');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.roundRect(pad.left, y, Math.max(barW, 4), barH, 6);
            ctx.fill();
            
            // Value text
            ctx.fillStyle = 'rgba(255,255,255,0.8)';
            ctx.font = 'bold 12px Inter, sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText(item.value, pad.left + barW + 8, y + barH / 2 + 4);
        });
    }
    
    _drawBarChart(ctx) {
        const data = this.data;
        if (!data.labels || !data.values) return;
        const pad = { top: 20, right: 20, bottom: 40, left: 50 };
        const w = this.width - pad.left - pad.right;
        const h = this.height - pad.top - pad.bottom;
        const max = Math.max(...data.values, 1);
        const barW = (w / data.values.length) * 0.6;
        const barGap = (w / data.values.length) * 0.4;
        
        ctx.strokeStyle = 'rgba(255,255,255,0.05)';
        for (let i = 0; i <= 4; i++) {
            const y = pad.top + (h / 4) * i;
            ctx.beginPath();
            ctx.moveTo(pad.left, y);
            ctx.lineTo(this.width - pad.right, y);
            ctx.stroke();
        }
        
        const grad = ctx.createLinearGradient(0, pad.top, 0, this.height - pad.bottom);
        grad.addColorStop(0, 'rgba(59,130,246,0.8)');
        grad.addColorStop(1, 'rgba(139,92,246,0.4)');
        
        data.values.forEach((val, i) => {
            const x = pad.left + i * (barW + barGap) + barGap / 2;
            const barH = (val / max) * h;
            const y = pad.top + h - barH;
            
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.roundRect(x, y, barW, barH, 4);
            ctx.fill();
            
            ctx.fillStyle = 'rgba(255,255,255,0.4)';
            ctx.font = '10px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(data.labels[i], x + barW / 2, this.height - pad.bottom + 18);
        });
    }
}

// API
window.refreshStats = async function() {
    try {
        const res = await fetch('/dashboard/api/stats');
        const data = await res.json();
        if (data.stats) {
            const cards = document.querySelectorAll('.crm-stat-value[data-target]');
            const keys = ['total_users', 'new_users_today', 'total_activities', 'total_logins'];
            cards.forEach(function(el, i) {
                if (data.stats[keys[i]] !== undefined) {
                    animateNumber(el, data.stats[keys[i]]);
                }
            });
        }
        if (data.chart) {
            new SimpleChart('registrationsChart', data.chart, 'line');
        }
    } catch (e) { console.error(e); }
};

window.refreshActivities = async function() {
    try {
        const res = await fetch('/dashboard/api/activities');
        const data = await res.json();
        const list = $('#activitiesList');
        if (!list || !data.activities) return;
        list.innerHTML = data.activities.map(a => `
            <div class="activity-item">
                <div class="activity-avatar">${(a.user_name||'U')[0]}</div>
                <div class="activity-info">
                    <div class="activity-text"><strong>${a.user_name||'Неизвестный'}</strong><span>${a.description}</span></div>
                    <div class="activity-meta">
                        <span>${new Date(a.created_at).toLocaleString('ru-RU')}</span>
                        ${a.ip_address ? `<span class="ip">${a.ip_address}</span>` : ''}
                    </div>
                </div>
            </div>`).join('');
    } catch (e) { console.error(e); }
};

function animateNumber(el, target) {
    if (!el) return;
    var start = parseInt(el.textContent.replace(/\s/g, '')) || 0;
    var duration = 1000;
    var startT = performance.now();
    
    function update(time) {
        var p = Math.min((time - startT) / duration, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.floor(start + (target - start) * eased).toLocaleString('ru-RU');
        if (p < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
}

// User Management
window.updateRole = async function(userId, role) {
    if (!confirm('Подтвердить смену роли?')) return;
    try {
        const res = await fetch(`/users/${userId}/role`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: `role=${encodeURIComponent(role)}&csrf_token=${window.CSRF_TOKEN}`
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.error || 'Ошибка');
    } catch (e) { alert('Ошибка соединения'); }
};

window.toggleStatus = async function(userId) {
    if (!confirm('Подтвердить изменение статуса?')) return;
    try {
        const res = await fetch(`/users/${userId}/toggle-status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `csrf_token=${encodeURIComponent(window.CSRF_TOKEN)}`
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.error || 'Ошибка');
    } catch (e) { alert('Ошибка соединения'); }
};

window.deleteUser = async function(userId) {
    if (!confirm('Удалить пользователя? Это действие нельзя отменить.')) return;
    try {
        const res = await fetch(`/users/${userId}/delete`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: `csrf_token=${window.CSRF_TOKEN}`
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.error || 'Ошибка');
    } catch (e) { alert('Ошибка соединения'); }
};
