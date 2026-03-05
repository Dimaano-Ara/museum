// Polyfills to add basic EventTarget-like methods to AR.js (THREEx) objects
// This mitigates errors like "arContext.addEventListener is not a function" when
// using AR.js builds that expect DOM-style event methods.
(function(){
  // As a last-resort fallback, add non-enumerable event methods to Object.prototype
  // This prevents "this.dispatchEvent is not a function" when AR.js calls
  // dispatchEvent on plain objects. We're careful not to overwrite existing DOM
  // event methods (which exist on EventTarget prototypes).
  try{
    if(typeof Object.prototype.addEventListener === 'undefined'){
      Object.defineProperty(Object.prototype, 'addEventListener', {
        value: function(type, handler){
          this._listeners = this._listeners || {};
          (this._listeners[type] = this._listeners[type] || []).push(handler);
        },
        configurable: true,
        writable: true,
        enumerable: false
      });
    }
    if(typeof Object.prototype.removeEventListener === 'undefined'){
      Object.defineProperty(Object.prototype, 'removeEventListener', {
        value: function(type, handler){
          this._listeners = this._listeners || {};
          var arr = this._listeners[type];
          if(!arr) return;
          var idx = arr.indexOf(handler);
          if(idx >= 0) arr.splice(idx, 1);
        },
        configurable: true,
        writable: true,
        enumerable: false
      });
    }
    if(typeof Object.prototype.dispatchEvent === 'undefined'){
      Object.defineProperty(Object.prototype, 'dispatchEvent', {
        value: function(evt){
          this._listeners = this._listeners || {};
          var arr = this._listeners[evt.type];
          if(arr){
            for(var i=0;i<arr.length;i++){
              try{ arr[i].call(this, evt); }catch(e){ console.error(e); }
            }
          }
          var onHandler = this['on' + evt.type];
          if(typeof onHandler === 'function'){
            try{ onHandler.call(this, evt); }catch(e){ console.error(e); }
          }
        },
        configurable: true,
        writable: true,
        enumerable: false
      });
    }
  }catch(e){ console.error('ar-polyfills: failed to polyfill Object.prototype', e); }

  function ensureProto(name){
    try{
      var C = window.THREEx && window.THREEx[name];
      if(!C || !C.prototype) return;

      if(!C.prototype.addEventListener){
        C.prototype.addEventListener = function(type, handler){
          this._listeners = this._listeners || {};
          (this._listeners[type] = this._listeners[type] || []).push(handler);
        };
      }

      if(!C.prototype.removeEventListener){
        C.prototype.removeEventListener = function(type, handler){
          this._listeners = this._listeners || {};
          var arr = this._listeners[type];
          if(!arr) return;
          var idx = arr.indexOf(handler);
          if(idx >= 0) arr.splice(idx, 1);
        };
      }

      if(!C.prototype.dispatchEvent){
        C.prototype.dispatchEvent = function(evt){
          this._listeners = this._listeners || {};
          var arr = this._listeners[evt.type];
          if(arr){
            for(var i=0;i<arr.length;i++){
              try{ arr[i].call(this, evt); }catch(e){ console.error(e); }
            }
          }
          var onHandler = this['on' + evt.type];
          if(typeof onHandler === 'function'){
            try{ onHandler.call(this, evt); }catch(e){ console.error(e); }
          }
        };
      }
    }catch(e){
      console.error('ar-polyfills: failed to patch', name, e);
    }
  }

  function applyAll(){
    ensureProto('ArToolkitContext');
    ensureProto('ArMarkerControls');
    ensureProto('ArToolkitSource');
  }

  if(window.THREEx){
    applyAll();
  } else {
    // Try when DOM is ready (AR.js script may define THREEx later)
    document.addEventListener('DOMContentLoaded', function(){
      if(window.THREEx) applyAll();
    });
    // Fallback after short delay in case scripts load later
    setTimeout(function(){ if(window.THREEx) applyAll(); }, 1000);
  }
})();
