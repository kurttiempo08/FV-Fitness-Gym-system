(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[134],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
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
  data: function data() {
    return {
      editMode: false,
      editModeRate: false,
      searching: "",
      list: [],
      filter: [],
      form: new Form({
        id: "",
        type: "",
        rate: ""
      })
    };
  },
  methods: {
    updateData: function updateData() {
      var _this = this;

      this.form.put("api/driverRate/" + this.form.id).then(function () {
        Fire.$emit("AfterCreate");
        toast.fire({
          icon: "success",
          title: "Update data successfully"
        });
        _this.editMode = false;

        _this.form.reset();
      })["catch"](function () {
        swal.fire("Error Found.", "warning");
      });
    },
    deleteData: function deleteData(id) {
      var _this2 = this;

      swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
      }).then(function (result) {
        if (result.value) {
          _this2.form["delete"]("api/driverRate/" + id).then(function () {
            swal.fire("Deleted!", "Your file has been deleted.", "success");
            _this2.editMode = false;

            _this2.form.reset();
          })["catch"](function () {
            swal.fire("Error Found.", "warning");
          });

          Fire.$emit("AfterCreate");
        }
      });
    },
    onChange: function onChange(e) {
      var element = e.sender.select();
      var dataItem = e.sender.dataItem(element[0]);
      this.form.fill(dataItem);
      this.editMode = true;
    },
    search: function search(ev) {
      this.filter = this.list.filter(function (item) {
        return item.type.match(ev);
      });
    },
    loadData: function loadData() {
      var _this3 = this;

      axios.get("api/driverRate").then(function (_ref) {
        var data = _ref.data;

        var numeral = __webpack_require__(/*! numeral */ "./node_modules/numeral/numeral.js");

        data.data.forEach(function (item) {
          item.ratePhp = 'Php ' + numeral(item.rate).format('0,0.00');
        });
        _this3.list = data.data;
        _this3.filter = _this3.list;
      });
    },
    createData: function createData() {
      var _this4 = this;

      this.$Progress.start();
      this.form.post("api/driverRate").then(function () {
        Fire.$emit("AfterCreate");
        toast.fire({
          icon: "success",
          title: "Added Data in successfully"
        });

        _this4.form.reset();
      })["catch"](function () {
        _this4.$Progress.fail();

        toast.fire({
          icon: "error",
          title: "Error Found"
        });
      });
      this.$Progress.finish();
    }
  },
  created: function created() {
    var _this5 = this;

    this.loadData();
    Fire.$on("AfterCreate", function () {
      _this5.loadData();
    });
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf&":
/*!*************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf& ***!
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
  return _c("div", { staticClass: "container" }, [
    _c("div", { staticClass: "row" }, [
      _c(
        "nav",
        { staticClass: "navbar navbar-expand-lg navbar-light bg-light" },
        [
          _c(
            "div",
            {
              staticClass: "collapse navbar-collapse",
              attrs: { id: "navbarNav" }
            },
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
                        attrs: { to: "/masterfile-client" }
                      },
                      [_vm._v("Client List")]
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
                        attrs: { to: "/masterfile-vehicle" }
                      },
                      [_vm._v("Vehicle Type")]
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
                        attrs: { to: "/masterfile-payment" }
                      },
                      [_vm._v("Payment Mode")]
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
                        attrs: { to: "/masterfile-driver-rate" }
                      },
                      [_vm._v("Driver/Operator Rate")]
                    )
                  ],
                  1
                )
              ])
            ]
          )
        ]
      ),
      _vm._v(" "),
      _c("div", { staticClass: "row mt-4" }, [
        _c("div", { staticClass: "col-sm" }, [
          _vm._v("\n        Add New Driver Rate\n        "),
          _c(
            "form",
            {
              on: {
                submit: function($event) {
                  $event.preventDefault()
                  _vm.editMode ? _vm.updateData() : _vm.createData()
                }
              }
            },
            [
              _c("div", { staticClass: "modal-body" }, [
                _c("div", { staticClass: "col-xs" }, [
                  _c("div", { staticClass: "row" }, [
                    _c("div", { staticClass: "col" }, [
                      _c("div", { staticClass: "form-group" }, [
                        _c(
                          "select",
                          {
                            directives: [
                              {
                                name: "model",
                                rawName: "v-model",
                                value: _vm.form.type,
                                expression: "form.type"
                              }
                            ],
                            staticClass: "form-control form-control-sm",
                            attrs: { name: "type", placeholder: "Type" },
                            on: {
                              change: function($event) {
                                var $$selectedVal = Array.prototype.filter
                                  .call($event.target.options, function(o) {
                                    return o.selected
                                  })
                                  .map(function(o) {
                                    var val = "_value" in o ? o._value : o.value
                                    return val
                                  })
                                _vm.$set(
                                  _vm.form,
                                  "type",
                                  $event.target.multiple
                                    ? $$selectedVal
                                    : $$selectedVal[0]
                                )
                              }
                            }
                          },
                          [
                            _c("option"),
                            _vm._v(" "),
                            _c("option", [_vm._v("GolfCart")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("Jeep")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("PHB")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("Lift Truck")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("OVL")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("Van Rental")]),
                            _vm._v(" "),
                            _c("option", [_vm._v("Wing Van")])
                          ]
                        )
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "col" }, [
                      _c("div", { staticClass: "form-group" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.form.rate,
                              expression: "form.rate"
                            }
                          ],
                          staticClass: "form-control form-control-sm",
                          attrs: {
                            type: "text",
                            name: "rate",
                            placeholder: "Rate"
                          },
                          domProps: { value: _vm.form.rate },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(_vm.form, "rate", $event.target.value)
                            }
                          }
                        })
                      ])
                    ])
                  ])
                ])
              ]),
              _vm._v(" "),
              _c("div", { staticClass: "modal-footer" }, [
                _c(
                  "button",
                  { staticClass: "btn btn-primary", attrs: { type: "submit" } },
                  [_vm._v(_vm._s(_vm.editMode ? "Update" : "Add New"))]
                ),
                _vm._v(" "),
                _vm.editMode
                  ? _c(
                      "button",
                      {
                        staticClass: "btn btn-danger",
                        attrs: { type: "button" },
                        on: {
                          click: function($event) {
                            return _vm.deleteData(_vm.form.id)
                          }
                        }
                      },
                      [_vm._v("Delete")]
                    )
                  : _vm._e()
              ])
            ]
          )
        ]),
        _vm._v(" "),
        _c(
          "div",
          { staticClass: "col-sm-7" },
          [
            _c("input", {
              directives: [
                {
                  name: "model",
                  rawName: "v-model",
                  value: _vm.searching,
                  expression: "searching"
                }
              ],
              staticClass: "form-control form-control-sm mb-2",
              attrs: { type: "text", placeholder: "Search by Vehicle Type..." },
              domProps: { value: _vm.searching },
              on: {
                keyup: function($event) {
                  return _vm.search(_vm.searching)
                },
                input: function($event) {
                  if ($event.target.composing) {
                    return
                  }
                  _vm.searching = $event.target.value
                }
              }
            }),
            _vm._v(" "),
            _c(
              "kendo-grid",
              {
                attrs: {
                  height: 400,
                  "data-source": _vm.filter,
                  selectable: true,
                  sortable: true
                },
                on: { change: _vm.onChange }
              },
              [
                _c("kendo-grid-column", {
                  attrs: { field: "id", title: "ID" }
                }),
                _vm._v(" "),
                _c("kendo-grid-column", {
                  attrs: { field: "type", title: "Vehicle Type" }
                }),
                _vm._v(" "),
                _c("kendo-grid-column", {
                  staticClass: "text-right",
                  attrs: { field: "ratePhp", title: "Rate" }
                })
              ],
              1
            )
          ],
          1
        )
      ])
    ])
  ])
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/masterfile/Driver-Rate.vue":
/*!************************************************************!*\
  !*** ./resources/js/components/masterfile/Driver-Rate.vue ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Driver-Rate.vue?vue&type=template&id=2c1e7bbf& */ "./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf&");
/* harmony import */ var _Driver_Rate_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Driver-Rate.vue?vue&type=script&lang=js& */ "./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Driver_Rate_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/masterfile/Driver-Rate.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Driver_Rate_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Driver-Rate.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Driver_Rate_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf& ***!
  \*******************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./Driver-Rate.vue?vue&type=template&id=2c1e7bbf& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/masterfile/Driver-Rate.vue?vue&type=template&id=2c1e7bbf&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_Driver_Rate_vue_vue_type_template_id_2c1e7bbf___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);