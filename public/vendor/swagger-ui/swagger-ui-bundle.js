/* Swagger UI Bundle JS - CDN Redirect */
// Redirect to CDN version since building from source is complex
(function() {
  var script = document.createElement('script');
  script.src = 'https://unpkg.com/swagger-ui-dist@5.18.3/swagger-ui-bundle.js';
  script.onload = function() {
    // Initialize Swagger UI after CDN script loads
    if (window.SwaggerUIBundle && window.swaggerUIConfig) {
      window.ui = SwaggerUIBundle(window.swaggerUIConfig);
    }
  };
  document.head.appendChild(script);
})();