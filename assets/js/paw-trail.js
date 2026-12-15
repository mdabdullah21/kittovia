/**
 * Kittovia Signature Paw-Print Cursor Trail
 * - Drops a paw print every ~56px of travel
 * - Alternating left/right of path, rotated along movement trajectory
 * - Alternating ink (#1E1B2E) and tangerine (#FF6B35)
 * - Opacity 0.65 -> fades out over 2.4s
 * - Ring buffer of 12 elements (zero DOM allocation during mousemove)
 * - Transforms + opacity only, requestAnimationFrame, passive listeners
 * - Viewport fixed coordinates for smooth scrolling support
 */

(function () {
  'use strict';

  // Respect reduced motion accessibility
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  function initPawTrail() {
    if (document.querySelector('.kt-paw-canvas')) return;

    const MAX_PAWS = 12;
    const STEP_DISTANCE = 56; // px travel distance
    const OFFSET_DISTANCE = 14; // px left/right gait offset

    const pawSvg = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
        <path d="M12 10.5c-3.1 0-5.5 2.2-5.5 5 0 2.2 2 3.8 5.5 3.8s5.5-1.6 5.5-3.8c0-2.8-2.4-5-5.5-5z"/>
        <ellipse cx="6.5" cy="9" rx="1.8" ry="2.4" transform="rotate(-20 6.5 9)"/>
        <ellipse cx="10" cy="6.2" rx="1.8" ry="2.6" transform="rotate(-7 10 6.2)"/>
        <ellipse cx="14" cy="6.2" rx="1.8" ry="2.6" transform="rotate(7 14 6.2)"/>
        <ellipse cx="17.5" cy="9" rx="1.8" ry="2.4" transform="rotate(20 17.5 9)"/>
      </svg>
    `;

    // Create fixed overlay canvas container
    const container = document.createElement('div');
    container.className = 'kt-paw-canvas';
    container.setAttribute('aria-hidden', 'true');
    document.body.appendChild(container);

    // Pre-instantiate 12 reusable DOM nodes (Ring Buffer)
    const ringBuffer = [];
    for (let i = 0; i < MAX_PAWS; i++) {
      const el = document.createElement('div');
      el.className = 'kt-paw-item';
      el.innerHTML = pawSvg;
      container.appendChild(el);
      ringBuffer.push(el);
    }

    let ringIndex = 0;
    let lastX = null;
    let lastY = null;
    let isLeftStep = false;
    let isInk = true;
    let ticking = false;
    let nextDrop = null;

    function dropPaw(x, y, angle, leftStep, ink) {
      const el = ringBuffer[ringIndex];
      ringIndex = (ringIndex + 1) % MAX_PAWS;

      // Calculate perpendicular gait offset (left or right)
      const perpAngle = angle + (leftStep ? -90 : 90);
      const rad = (perpAngle * Math.PI) / 180;
      const finalX = x + Math.cos(rad) * OFFSET_DISTANCE;
      const finalY = y + Math.sin(rad) * OFFSET_DISTANCE;

      // Reset animation classes
      el.classList.remove('kt-paw-animate', 'kt-paw-ink', 'kt-paw-tangerine');
      el.classList.add(ink ? 'kt-paw-ink' : 'kt-paw-tangerine');

      // Set transform with 3D translation & rotation matching movement angle
      el.style.transform = `translate3d(${finalX - 13}px, ${finalY - 13}px, 0) rotate(${angle + 90}deg)`;

      // Force layout reflow so animation restarts cleanly
      void el.offsetWidth;

      el.classList.add('kt-paw-animate');
    }

    function handleMouseMove(e) {
      // Use clientX and clientY because container is position: fixed
      const currentX = e.clientX;
      const currentY = e.clientY;

      if (lastX === null || lastY === null) {
        lastX = currentX;
        lastY = currentY;
        return;
      }

      const dx = currentX - lastX;
      const dy = currentY - lastY;
      const dist = Math.hypot(dx, dy);

      if (dist >= STEP_DISTANCE) {
        const angle = (Math.atan2(dy, dx) * 180) / Math.PI;
        nextDrop = {
          x: currentX,
          y: currentY,
          angle: angle,
          leftStep: isLeftStep,
          ink: isInk
        };

        isLeftStep = !isLeftStep;
        isInk = !isInk;
        lastX = currentX;
        lastY = currentY;

        if (!ticking) {
          requestAnimationFrame(() => {
            if (nextDrop) {
              dropPaw(nextDrop.x, nextDrop.y, nextDrop.angle, nextDrop.leftStep, nextDrop.ink);
              nextDrop = null;
            }
            ticking = false;
          });
          ticking = true;
        }
      }
    }

    window.addEventListener('mousemove', handleMouseMove, { passive: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPawTrail);
  } else {
    initPawTrail();
  }
})();
