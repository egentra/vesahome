import bpy
import sys
import os


def clear_scene():
    bpy.ops.object.select_all(action='SELECT')
    bpy.ops.object.delete(use_global=False)
    for block in bpy.data.meshes:
        bpy.data.meshes.remove(block, do_unlink=True)
    for block in bpy.data.materials:
        bpy.data.materials.remove(block, do_unlink=True)
    for block in bpy.data.images:
        bpy.data.images.remove(block, do_unlink=True)


def build_carpet_plane(image_path, width_m, height_m):
    bpy.ops.mesh.primitive_plane_add(size=1, location=(0, 0, 0))
    plane = bpy.context.active_object
    plane.name = "CarpetPlane"

    plane.scale[0] = width_m / 2.0
    plane.scale[1] = height_m / 2.0
    plane.scale[2] = 1.0

    material = bpy.data.materials.new(name="CarpetMaterial")
    material.use_nodes = True
    nodes = material.node_tree.nodes
    links = material.node_tree.links

    nodes.clear()
    output_node = nodes.new(type='ShaderNodeOutputMaterial')
    bsdf_node = nodes.new(type='ShaderNodeBsdfPrincipled')
    tex_node = nodes.new(type='ShaderNodeTexImage')
    tex_coord = nodes.new(type='ShaderNodeTexCoord')
    mapping = nodes.new(type='ShaderNodeMapping')

    img = bpy.data.images.load(image_path)
    tex_node.image = img

    links.new(tex_coord.outputs['UV'], mapping.inputs['Vector'])
    links.new(mapping.outputs['Vector'], tex_node.inputs['Vector'])
    links.new(tex_node.outputs['Color'], bsdf_node.inputs['Base Color'])
    links.new(bsdf_node.outputs['BSDF'], output_node.inputs['Surface'])

    plane.data.materials.append(material)

    bpy.ops.object.shade_smooth()

    return plane


def export_glb(output_path):
    out_dir = os.path.dirname(output_path)
    if out_dir and not os.path.exists(out_dir):
        os.makedirs(out_dir, exist_ok=True)

    bpy.ops.export_scene.gltf(
        filepath=output_path,
        export_format='GLB',
        export_yup=True,
        export_apply=True,
        export_texcoords=True,
        export_normals=True,
        export_materials='EXPORT'
    )


def main():
    argv = sys.argv
    if "--" not in argv:
        raise Exception("Arguments missing")

    args = argv[argv.index("--") + 1:]
    if len(args) < 4:
        raise Exception("Usage: image_path output_glb width_m height_m")

    image_path = args[0]
    output_glb = args[1]
    width_m = float(args[2])
    height_m = float(args[3])

    if not os.path.exists(image_path):
        raise Exception("Image not found: " + image_path)

    clear_scene()
    build_carpet_plane(image_path, width_m, height_m)
    export_glb(output_glb)


if __name__ == "__main__":
    main()
