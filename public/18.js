(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[18],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var moment__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! moment */ "./node_modules/moment/moment.js");
/* harmony import */ var moment__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(moment__WEBPACK_IMPORTED_MODULE_0__);
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//

/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    AgGridVue: AgGridVue
  },
  data: function data() {
    return {
      gridApi: null,
      columnApi: null,
      filter: [],
      payment_type: 'REQ'
    };
  },
  methods: {
    onChange: function onChange(e) {
      var selectedRows = this.gridApi.getSelectedNodes();
      var selectedData = selectedRows.map(function (node) {
        return node.data;
      });
      this.$emit('search', selectedData[0]);
      $('#searchSOA').modal('hide');
    },
    get_soa: function get_soa() {
      var _this = this;

      axios.get('rental_liftruck_soa/payment/' + this.datefrom + '/' + this.dateto + '/' + this.payment_type).then(function (_ref) {
        var data = _ref.data;
        _this.filter = data.data;
      });
    },
    onGridReady: function onGridReady(params) {
      this.gridApi = params.api;
      this.columnApi = params.columnApi;
    }
  },
  created: function created() {
    this.columnDefs = [{
      headerName: 'SOA Date',
      field: 'soa_date',
      resizable: true,
      width: 170
    }, {
      headerName: 'SOA No',
      field: 'series_no',
      resizable: true,
      width: 170
    }, {
      headerName: 'Billed To',
      field: 'billed_name',
      resizable: true,
      width: 170
    }, {
      headerName: 'Charge Invoice No',
      field: 'charge_invoice_no',
      resizable: true,
      width: 170
    }, {
      headerName: 'Status',
      field: 'status',
      resizable: true,
      width: 170
    }, {
      headerName: 'Amount',
      field: 'amount',
      resizable: true,
      width: 170,
      cellStyle: {
        textAlign: 'center'
      },
      valueFormatter: this.$root.currencyFormatter
    }];
    this.datefrom = moment__WEBPACK_IMPORTED_MODULE_0___default()().format('YYYY-MM-DD');
    this.dateto = moment__WEBPACK_IMPORTED_MODULE_0___default()().format('YYYY-MM-DD');
    this.filter = [];
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0&":
/*!*************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0& ***!
  \*************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c(
    "nav",
    { staticClass: "navbar navbar-expand-lg navbar-light bg-light" },
    [
      _c("span", { staticClass: "navbar-brand mb-0 h3" }, [
        _vm._v("LIFT TRUCK SECTION")
      ]),
      _vm._v(" "),
      _c(
        "div",
        { staticClass: "collapse navbar-collapse", attrs: { id: "navbarNav" } },
        [
          _c("ul", { staticClass: "navbar-nav" }, [
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-list"
                    }
                  },
                  [_vm._v("Lift Truck List")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-location"
                    }
                  },
                  [_vm._v("Route")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-driver"
                    }
                  },
                  [_vm._v("Drivers")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-po"
                    }
                  },
                  [_vm._v("Purchase Order")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-rental"
                    }
                  },
                  [_vm._v("Rental")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-soa"
                    }
                  },
                  [_vm._v("Create SOA")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-payment"
                    }
                  },
                  [_vm._v("Payment Collection")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-ledger"
                    }
                  },
                  [_vm._v("Ledger")]
                )
              ],
              1
            ),
            _vm._v(" "),
            _c(
              "li",
              { staticClass: "nav-item" },
              [
                _c(
                  "router-link",
                  {
                    staticClass: "nav-link",
                    attrs: {
                      tag: "a",
                      "active-class": "active",
                      exact: "",
                      to: "/liftruck-reports"
                    }
                  },
                  [_vm._v("Reports")]
                )
              ],
              1
            )
          ])
        ]
      )
    ]
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479&":
/*!*******************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479& ***!
  \*******************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c("div", { staticClass: "container" }, [
    _c(
      "div",
      {
        staticClass: "modal fade",
        attrs: {
          id: "searchSOA",
          tabindex: "-1",
          role: "dialog",
          "aria-labelledby": "addNewLabel",
          "aria-hidden": "true"
        }
      },
      [
        _c("div", { staticClass: "modal-dialog modal-lg" }, [
          _c("div", { staticClass: "modal-content" }, [
            _vm._m(0),
            _vm._v(" "),
            _c("div", { staticClass: "modal-body" }, [
              _c("div", { staticClass: "container" }, [
                _c("div", { staticClass: "row" }, [
                  _vm._v(
                    "\n                            Search by SOA Date\n                        "
                  )
                ]),
                _vm._v(" "),
                _c("div", { staticClass: "row mt-3" }, [
                  _c("div", { staticClass: "col-sm" }, [
                    _c("input", {
                      directives: [
                        {
                          name: "model",
                          rawName: "v-model",
                          value: _vm.datefrom,
                          expression: "datefrom"
                        }
                      ],
                      staticClass: "form-control form-control-sm mb-2",
                      attrs: { type: "date", placeholder: "Search Rental..." },
                      domProps: { value: _vm.datefrom },
                      on: {
                        input: function($event) {
                          if ($event.target.composing) {
                            return
                          }
                          _vm.datefrom = $event.target.value
                        }
                      }
                    })
                  ]),
                  _vm._v(" "),
                  _c("div", { staticClass: "col-sm" }, [
                    _c("input", {
                      directives: [
                        {
                          name: "model",
                          rawName: "v-model",
                          value: _vm.dateto,
                          expression: "dateto"
                        }
                      ],
                      staticClass: "form-control form-control-sm mb-2",
                      attrs: { type: "date", placeholder: "Search Rental..." },
                      domProps: { value: _vm.dateto },
                      on: {
                        input: function($event) {
                          if ($event.target.composing) {
                            return
                          }
                          _vm.dateto = $event.target.value
                        }
                      }
                    })
                  ]),
                  _vm._v(" "),
                  _c("div", { staticClass: "col" }, [
                    _c(
                      "button",
                      {
                        staticClass: "btn btn-secondary",
                        on: {
                          click: function($event) {
                            return _vm.get_soa()
                          }
                        }
                      },
                      [_vm._v("Generate")]
                    )
                  ])
                ]),
                _vm._v(" "),
                _c("div", { staticClass: "row mt-2" }, [
                  _c(
                    "div",
                    { staticClass: "col" },
                    [
                      _c("ag-grid-vue", {
                        staticClass: "ag-theme-balham",
                        staticStyle: { height: "200px" },
                        attrs: {
                          columnDefs: _vm.columnDefs,
                          rowData: _vm.filter,
                          rowSelection: "single"
                        },
                        on: {
                          "grid-ready": _vm.onGridReady,
                          selectionChanged: _vm.onChange
                        }
                      })
                    ],
                    1
                  )
                ])
              ])
            ])
          ])
        ])
      ]
    )
  ])
}
var staticRenderFns = [
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-header" }, [
      _c("h4", { staticClass: "modal-title" }, [_vm._v("SOA Review")]),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "close",
          attrs: {
            type: "button",
            "data-dismiss": "modal",
            "aria-label": "Close"
          }
        },
        [_c("span", { attrs: { "aria-hidden": "true" } }, [_vm._v("×")])]
      )
    ])
  }
]
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/liftruck/LiftTruck.png":
/*!********************************************************!*\
  !*** ./resources/js/components/liftruck/LiftTruck.png ***!
  \********************************************************/
/*! no static exports found */
/***/ (function(module, exports) {

module.exports = "/images/LiftTruck.png?da61557599ebb8f7b52916f82b5bfeb9";

/***/ }),

/***/ "./resources/js/components/liftruck/Liftruck-Menu.vue":
/*!************************************************************!*\
  !*** ./resources/js/components/liftruck/Liftruck-Menu.vue ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Liftruck-Menu.vue?vue&type=template&id=89804ff0& */ "./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");

var script = {}


/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_1__["default"])(
  script,
  _Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/liftruck/Liftruck-Menu.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0& ***!
  \*******************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./Liftruck-Menu.vue?vue&type=template&id=89804ff0& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-Menu.vue?vue&type=template&id=89804ff0&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_Menu_vue_vue_type_template_id_89804ff0___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/liftruck/Liftruck-SOA-Search.vue":
/*!******************************************************************!*\
  !*** ./resources/js/components/liftruck/Liftruck-SOA-Search.vue ***!
  \******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Liftruck-SOA-Search.vue?vue&type=template&id=417f0479& */ "./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479&");
/* harmony import */ var _Liftruck_SOA_Search_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Liftruck-SOA-Search.vue?vue&type=script&lang=js& */ "./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Liftruck_SOA_Search_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/liftruck/Liftruck-SOA-Search.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_SOA_Search_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Liftruck-SOA-Search.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_SOA_Search_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479& ***!
  \*************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./Liftruck-SOA-Search.vue?vue&type=template&id=417f0479& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/liftruck/Liftruck-SOA-Search.vue?vue&type=template&id=417f0479&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Liftruck_SOA_Search_vue_vue_type_template_id_417f0479___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);