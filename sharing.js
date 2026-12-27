(function () {
 'use strict';
 var section = document.querySelector('.tiny-post-sharing');
 if (!section) return;
 var status = section.querySelector('.tiny-share-status');
 var form = section.querySelector('.tiny-mastodon-share');
 function fallbackCopy(value) {
  var input = document.createElement('textarea');
  input.value = value;
  input.style.position = 'fixed';
  input.style.opacity = '0';
  document.body.appendChild(input);
  input.select();
  var copied = document.execCommand('copy');
  input.remove();
  if (!copied) throw new Error('copy failed');
 }
 section.addEventListener('click', function (event) {
  var button = event.target.closest('[data-share-action]');
  if (!button || !section.contains(button)) return;
  var action = button.getAttribute('data-share-action');
  if (action === 'mastodon' && form) {
   form.hidden = false;
   form.querySelector('input').focus();
  } else if (action === 'cancel' && form) {
   form.hidden = true;
   section.querySelector('[data-share-action="mastodon"]').focus();
  } else if (action === 'instagram') {
   var value = section.getAttribute('data-share-url');
   var copy = navigator.clipboard && window.isSecureContext
    ? navigator.clipboard.writeText(value).catch(function () { fallbackCopy(value); })
    : Promise.resolve().then(function () { fallbackCopy(value); });
   copy.then(function () { status.textContent = 'Link copied for Instagram.'; })
    .catch(function () { status.textContent = 'Copy the URL from the address bar.'; });
  }
 });
 if (form) form.addEventListener('submit', function (event) {
  event.preventDefault();
  var instance = form.querySelector('input').value.trim();
  var parsed;
  try { parsed = new URL(instance.indexOf('://') < 0 ? 'https://' + instance : instance); }
  catch (_) { status.textContent = 'Enter a server such as mastodon.social.'; return; }
  if (parsed.protocol !== 'https:' || parsed.username || parsed.password || !/^[a-z0-9.-]+$/i.test(parsed.hostname) || parsed.hostname.indexOf('.') < 0 || parsed.port || (parsed.pathname !== '/' && parsed.pathname !== '') || parsed.search || parsed.hash) {
   status.textContent = 'Enter the HTTPS hostname only.';
   return;
  }
  window.open(parsed.origin + '/share?text=' + encodeURIComponent(section.getAttribute('data-share-title') + ' ' + section.getAttribute('data-share-url')), '_blank', 'noopener,noreferrer');
 });
}());

