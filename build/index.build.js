/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = "./src/index.js");
/******/ })
/************************************************************************/
/******/ ({

/***/ "./src/index.js":
/*!**********************!*\
  !*** ./src/index.js ***!
  \**********************/
/*! no static exports found */
/***/ (function(module, exports) {

eval("var el = wp.element.createElement,\n    registerBlockType = wp.blocks.registerBlockType,\n    TextControl = wp.components.TextControl,\n    InspectorControls = wp.editor.InspectorControls;\nblockStyle = {\n  fontFamily: 'Roboto',\n  backgroundColor: '#900',\n  color: '#fff',\n  padding: '20px'\n};\nvar iconEl = el('svg', {\n  width: 20,\n  height: 20\n}, el('path', {\n  d: \"M16.1,16.6h-2.5c-1,0-1.9-0.6-2.4-1.5L11,14.5c-0.2-0.4-0.5-0.6-0.9-0.6c-0.4,0-0.8,0.2-0.9,0.6l-0.3,0.6 c-0.4,0.9-1.3,1.5-2.4,1.5H3.9c-2.2,0-3.9-1.8-3.9-3.9V7.3c0-2.2,1.8-3.9,3.9-3.9h12.2c2.2,0,3.9,1.8,3.9,3.9v1.5 c0,0.4-0.3,0.8-0.8,0.8c-0.4,0-0.8-0.3-0.8-0.8V7.3c0-1.3-1.1-2.3-2.3-2.3H3.9C2.6,4.9,1.6,6,1.6,7.3v5.4c0,1.3,1.1,2.3,2.3,2.3 h2.6c0.4,0,0.8-0.2,0.9-0.6l0.3-0.6c0.4-0.9,1.3-1.5,2.4-1.5c1,0,1.9,0.6,2.4,1.5l0.3,0.6c0.2,0.4,0.5,0.6,0.9,0.6h2.5 c1.3,0,2.3-1.1,2.3-2.3c0-0.4,0.3-0.8,0.8-0.8c0.4,0,0.8,0.3,0.8,0.8C20,14.9,18.2,16.6,16.1,16.6L16.1,16.6z M16.7,9.4 c0-1.3-1.1-2.3-2.3-2.3C13,7.1,12,8.1,12,9.4s1.1,2.3,2.3,2.3C15.6,11.7,16.7,10.7,16.7,9.4L16.7,9.4z M15.1,9.4 c0,0.4-0.4,0.8-0.8,0.8c-0.4,0-0.8-0.4-0.8-0.8s0.4-0.8,0.8-0.8C14.8,8.6,15.1,9,15.1,9.4L15.1,9.4z M8,9.4C8,8.1,7,7.1,5.7,7.1 S3.3,8.1,3.3,9.4s1.1,2.3,2.3,2.3S8,10.7,8,9.4L8,9.4z M6.4,9.4c0,0.4-0.4,0.8-0.8,0.8c-0.4,0-0.8-0.4-0.8-0.8s0.4-0.8,0.8-0.8 C6.1,8.6,6.4,9,6.4,9.4L6.4,9.4z M6.4,9.4\"\n})); // async function getPano(id) {\n//     try {\n//         const response = await axios.get('/vr/wp-json/wpvr/v1/panodata/' + id);\n//     } catch (error) {\n//         console.error(error);\n//     }\n// }\n\nregisterBlockType('wpvr/wpvr-block', {\n  title: 'WPVR',\n  //Title seen in the editor for the block\n  icon: iconEl,\n  //using WordPress' dashboard icons\n  category: 'common',\n  edit: function edit(props) {\n    var id = props.attributes.id;\n\n    if (id == undefined) {\n      id = 0;\n    } else {\n      id = props.attributes.id;\n    }\n\n    var width = props.attributes.width;\n\n    if (width == undefined) {\n      width = '600';\n    } else {\n      width = props.attributes.width;\n    }\n\n    var height = props.attributes.height;\n\n    if (height == undefined) {\n      height = '400';\n    } else {\n      height = props.attributes.height;\n    } // const content = '<script>console.log(\"String\")</script><div id=\"#'+id+'\" class=\"pano-wrap\" style={\"text-aligh:center; \" }><i class=\"fa fa-times\" id=\"cross\"></i>div id=\"custom-ifram\" style=\"display: none;\"></div>'\n\n\n    return [el(InspectorControls, {}, el(TextControl, {\n      label: 'Id',\n      value: props.attributes.id,\n      onChange: function onChange(value) {\n        props.setAttributes({\n          id: value\n        }); // props.setAttributes( { content: content } );\n      }\n    })), el(InspectorControls, {}, el(TextControl, {\n      label: 'Width',\n      value: props.attributes.width,\n      onChange: function onChange(value) {\n        props.setAttributes({\n          width: value\n        });\n      }\n    })), el(InspectorControls, {}, el(TextControl, {\n      label: 'Height',\n      value: props.attributes.height,\n      onChange: function onChange(value) {\n        props.setAttributes({\n          height: value\n        });\n      }\n    })), React.createElement(\"p\", {\n      className: \"wpvr-block-content\"\n    }, \"WPVR id=\", id, \", Width=\", width, \"px, Height=\", height, \"px\")];\n  },\n  save: function save(props) {\n    // const test = axios.get('/vr/wp-json/wpvr/v1/panodata/' + props.attributes.id)\n    // .then(function (response) {            \n    //     var wpvrdata = JSON.parse(response.data);\n    //     var panoid = wpvrdata[0]['panoid'];\n    //     var scenes = wpvrdata[1]; \n    //     // var panoshow = pannellum.viewer(panoid, scenes);\n    // });\n    // var width = props.attributes.width;\n    // var height = props.attributes.height;\n    // return (\n    //     <div id={'pano' + props.attributes.id} class='pano-wrap' style={'text-aligh:center; width:' + width + ';height:' + height + ';' }>\n    //         <i class=\"fa fa-times\" id=\"cross\"></i>\t\n    //         <div id=\"custom-ifram\" style=\"display: none;\">\n    //         </div>\n    //     </div>    \n    // )\n    return null;\n  }\n});\n\n//# sourceURL=webpack:///./src/index.js?");

/***/ })

/******/ });